<?php

/**
 * PornPixDownloader
 *
 * Inane Library
 *
 * $Id$
 * $Date$
 *
 * PHP version 8.6
 *
 * @author   Philip Michael Raab <philip@inane.co.za>
 * @package  inanepain\downloader
 * @category downloader
 *
 * @license  UNLICENSE
 * @license  https://unlicense.org/UNLICENSE UNLICENSE
 */

declare(strict_types = 1);

namespace Knot\Downloader;

use DOMDocument;
use DOMElement;
use DOMXPath;
use Inane\Cli\Cli;
use Inane\Cli\Progress\Bar;
use InvalidArgumentException;
use PDO;
use PDOException;
use RuntimeException;

use function array_pop;
use function basename;
use function count;
use function curl_error;
use function curl_exec;
use function curl_getinfo;
use function curl_init;
use function curl_setopt_array;
use function date;
use function dirname;
use function explode;
use function file_put_contents;
use function filter_var;
use function getcwd;
use function implode;
use function in_array;
use function is_array;
use function is_dir;
use function is_string;
use function libxml_clear_errors;
use function libxml_use_internal_errors;
use function mkdir;
use function parse_url;
use function pathinfo;
use function preg_match;
use function preg_replace;
use function rawurldecode;
use function rtrim;
use function strtolower;
use function trim;

use const CURLINFO_RESPONSE_CODE;
use const CURLOPT_CONNECTTIMEOUT;
use const CURLOPT_FOLLOWLOCATION;
use const CURLOPT_MAXREDIRS;
use const CURLOPT_PROTOCOLS;
use const CURLOPT_REDIR_PROTOCOLS;
use const CURLOPT_RETURNTRANSFER;
use const CURLOPT_TIMEOUT;
use const CURLOPT_USERAGENT;
use const CURLPROTO_HTTP;
use const CURLPROTO_HTTPS;
use const DIRECTORY_SEPARATOR;
use const FILTER_VALIDATE_URL;
use const LIBXML_NOERROR;
use const LIBXML_NONET;
use const LIBXML_NOWARNING;
use const LOCK_EX;
use const PATHINFO_EXTENSION;
use const PATHINFO_FILENAME;
use const PHP_URL_PATH;
use const PHP_URL_SCHEME;

/**
 * PornPixDownloader
 *
 * inane-fw
 *
 * @version 0.1.0
 */
final readonly class PornPixDownloader {
    /**
     * @param string|null $outputRoot   Base directory for downloads; defaults to the current working directory.
     * @param string      $databaseFile SQLite database file used for the download cache.
     */
    public function __construct(
        /** Base directory under which dated download folders are created. */
        private ?string $outputRoot = null,
        /** SQLite database file holding the download_cache table. */
        private string $databaseFile = 'data/inane-fw.sqlite',
    ) {}

    /**
     * Download images linked by `#main li a` into a directory named from the page's h1.
     *
     * @param string $pageUrl HTTP(S) URL of the gallery page.
     *
     * @return list<string> Paths of successfully downloaded files.
     *
     * @throws InvalidArgumentException If the URL is not a valid HTTP(S) URL.
     * @throws RuntimeException If the page cannot be fetched, parsed or written to disk.
     */
    public function downloadImagesFromPage(string $pageUrl): array {
        if (!filter_var($pageUrl, FILTER_VALIDATE_URL) || !in_array(strtolower((string)parse_url($pageUrl, PHP_URL_SCHEME)), [
                'http',
                'https',
            ], true)) {
            throw new InvalidArgumentException('A valid HTTP or HTTPS page URL is required.');
        }

        // Fetch the page and parse it quietly, as real-world HTML is rarely valid.
        $html = $this->fetchUrl($pageUrl);
        $previous = libxml_use_internal_errors(true);
        try {
            $document = new DOMDocument();
            if (!$document->loadHTML($html, LIBXML_NONET | LIBXML_NOWARNING | LIBXML_NOERROR)) {
                throw new RuntimeException('Could not parse the page HTML.');
            }
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }

        $xpath = new DOMXPath($document);
        $heading = trim($xpath->evaluate('string((//h1)[1])'));
        if ($heading === '') {
            throw new RuntimeException('The page does not contain a non-empty h1 title.');
        }

        // Sanitise the h1 title into a safe directory name.
        $directoryName = preg_replace('/[<>:"\/|?*\x00-\x1F]/u', '_', $heading) ?? '';
        $directoryName = trim($directoryName, " .\t\n\r\0\x0B");
        if ($directoryName === '' || $directoryName === '.' || $directoryName === '..') {
            $directoryName = 'downloads';
        }

        $outputRoot = $this->outputRoot ?? getcwd() ?: '.';

        // A stored URL means the page was already downloaded (cache hit).
        $pdo = $this->openCache();
        if ($this->isCached($pdo, $pageUrl)) {
            Cli::line("Already downloaded: $pageUrl");

            return [];
        }

        $links = $xpath->query('//*[@id="main"]//li//a[@href]');
        if ($links === false) {
            throw new RuntimeException('Could not find image links in #main.');
        }

        $targetDirectory = rtrim($outputRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . date('Y-m-d') . DIRECTORY_SEPARATOR . $directoryName;
        if (!is_dir($targetDirectory) && !mkdir($targetDirectory, 0775, true) && !is_dir($targetDirectory)) {
            throw new RuntimeException("Could not create download directory: $targetDirectory");
        }

        $total = $links->length;
        Cli::line("Found $total image link(s) for $heading.");

        $bar = new Bar($heading, $total);
        $saved = [];
        $usedNames = [];
        $processed = 0;
        foreach($links as $link) {
            if (!$link instanceof DOMElement) {
                continue;
            }
            $processed++;
            $imageUrl = $this->resolveUrl($pageUrl, trim($link->getAttribute('href')));
            if ($imageUrl === null) {
                Cli::err("[$processed/$total] Skipping invalid image link.");
                $bar->tick(1, "[$processed/$total] $heading");
                continue;
            }

            try {
                $image = $this->fetchUrl($imageUrl);
            } catch (RuntimeException) {
                Cli::err("[$processed/$total] Failed to download image.");
                $bar->tick(1, "[$processed/$total] $heading");
                continue;
            }

            // Derive a safe file name, suffixing duplicates with a counter.
            $path = (string)parse_url($imageUrl, PHP_URL_PATH);
            $name = basename($path);
            if ($name === '' || $name === '/' || $name === '.') {
                $name = 'image-' . (count($saved) + 1) . '.jpg';
            }
            $name = preg_replace('/[^A-Za-z0-9._-]+/', '_', rawurldecode($name)) ?: 'image.jpg';
            $stem = pathinfo($name, PATHINFO_FILENAME);
            $extension = pathinfo($name, PATHINFO_EXTENSION);
            $key = strtolower($name);
            $usedNames[$key] = ($usedNames[$key] ?? 0) + 1;
            if ($usedNames[$key] > 1) {
                $name = $stem . '-' . $usedNames[$key] . ($extension !== '' ? '.' . $extension : '');
            }

            $destination = $targetDirectory . DIRECTORY_SEPARATOR . $name;
            if (file_put_contents($destination, $image, LOCK_EX) === false) {
                Cli::err("[$processed/$total] Could not save $name.");
                $bar->tick(1, "[$processed/$total] $heading");
                continue;
            }
            $saved[] = $destination;
            $bar->tick(1, "[$processed/$total] $heading");
        }

        $bar->finish();

        $pdo->prepare('INSERT OR IGNORE INTO download_cache (url) VALUES (:url)')->execute(['url' => $pageUrl]);

        Cli::line('Finished: saved ' . count($saved) . " of $total image(s) to $targetDirectory.");

        return $saved;
    }

    /**
     * Open the cache database, creating the download_cache table if missing.
     *
     * @return PDO Database connection.
     *
     * @throws RuntimeException If the database cannot be opened.
     */
    private function openCache(): PDO {
        try {
            $pdo = new PDO('sqlite:' . $this->databaseFile, options: [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            $pdo->exec('CREATE TABLE IF NOT EXISTS download_cache (id INTEGER NOT NULL PRIMARY KEY AUTOINCREMENT, url TEXT NOT NULL UNIQUE, created INTEGER NOT NULL DEFAULT (UNIXEPOCH()))');
        } catch (PDOException $e) {
            throw new RuntimeException('Could not open download cache: ' . $e->getMessage(), 0, $e);
        }

        return $pdo;
    }

    /**
     * Check whether a page URL is already in the cache.
     *
     * @param PDO    $pdo Cache connection.
     * @param string $url Page URL.
     *
     * @return bool True on a cache hit.
     *
     * @throws PDOException If the query fails.
     */
    private function isCached(PDO $pdo, string $url): bool {
        $statement = $pdo->prepare('SELECT 1 FROM download_cache WHERE url = :url');
        $statement->execute(['url' => $url]);

        return $statement->fetchColumn() !== false;
    }

    /**
     * Fetch a URL over HTTP(S) and return the response body.
     *
     * @param string $url Absolute HTTP(S) URL.
     *
     * @return string Response body.
     *
     * @throws RuntimeException If the request fails or returns a non-2xx status.
     */
    private function fetchUrl(string $url): string {
        $handle = curl_init($url);
        if ($handle === false) {
            throw new RuntimeException('Could not initialise the HTTP request.');
        }

        curl_setopt_array($handle, [
            CURLOPT_RETURNTRANSFER  => true,
            CURLOPT_FOLLOWLOCATION  => true,
            CURLOPT_MAXREDIRS       => 5,
            CURLOPT_CONNECTTIMEOUT  => 10,
            CURLOPT_TIMEOUT         => 60,
            CURLOPT_USERAGENT       => 'PHP image downloader/1.0',
            CURLOPT_PROTOCOLS       => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
        ]);

        $body = curl_exec($handle);
        $status = (int)curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
        $error = curl_error($handle);

        if (!is_string($body) || $status < 200 || $status >= 300) {
            throw new RuntimeException("Request failed for $url (HTTP $status): $error");
        }

        return $body;
    }

    /**
     * Resolve a link reference against a base URL.
     *
     * @param string $baseUrl   Page URL used as the base.
     * @param string $reference Raw href value.
     *
     * @return string|null Absolute URL, or null when the reference is unusable.
     */
    private function resolveUrl(string $baseUrl, string $reference): ?string {
        if ($reference === '' || str_starts_with($reference, '#') || str_starts_with($reference, 'data:')) {
            return null;
        }

        if (preg_match('~^https?://~i', $reference)) {
            return $reference;
        }

        $base = parse_url($baseUrl);
        if (!is_array($base) || !isset($base['scheme'], $base['host'])) {
            return null;
        }
        $origin = $base['scheme'] . '://' . $base['host'] . (isset($base['port']) ? ':' . $base['port'] : '');
        if (str_starts_with($reference, '//')) {
            return $base['scheme'] . ':' . $reference;
        }
        if (str_starts_with($reference, '?')) {
            return $origin . ($base['path'] ?? '/') . $reference;
        }

        $path = (string)parse_url($reference, PHP_URL_PATH);
        $suffix = preg_replace('/^[^?#]*/', '', $reference) ?? '';
        if (str_starts_with($path, '/')) {
            return $origin . $path . $suffix;
        }

        $basePath = $base['path'] ?? '/';
        $directory = str_ends_with($basePath, '/') ? $basePath : dirname($basePath) . '/';
        $segments = [];
        foreach(explode('/', $directory . $path) as $segment) {
            if ($segment === '' || $segment === '.') {
                continue;
            }
            if ($segment === '..') {
                array_pop($segments);
            } else {
                $segments[] = $segment;
            }
        }

        return $origin . '/' . implode('/', $segments) . $suffix;
    }
}
