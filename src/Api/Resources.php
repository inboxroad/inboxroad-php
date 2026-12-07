<?php

declare(strict_types=1);

namespace Inboxroad\Api;

use Inboxroad\HttpClient\HttpClientInterface;
use Inboxroad\HttpClient\HttpResponseInterface;

/**
 * Sending feedback, contact data and email templates.
 */
readonly class Resources
{
    private const CONTACT_LISTS = '/api/v2/contacts-lists/';
    private const EMAIL_TEMPLATES = '/api/v2/email-templates/';

    public function __construct(private HttpClientInterface $httpClient)
    {
    }

    /** @param array<string, mixed> $query */
    public function bounces(array $query = []): HttpResponseInterface
    {
        return $this->get('bounces', $query);
    }

    /** @param array<string, mixed> $query */
    public function complaints(array $query = []): HttpResponseInterface
    {
        return $this->get('fbl', $query);
    }

    /** @param array<string, mixed> $query */
    public function contactLists(array $query = []): HttpResponseInterface
    {
        return $this->get(self::CONTACT_LISTS, $query);
    }

    public function contactList(string $listId): HttpResponseInterface
    {
        return $this->get($this->contactListPath($listId));
    }

    /** @param array<string, mixed> $payload */
    public function createContactList(array $payload): HttpResponseInterface
    {
        return $this->post(self::CONTACT_LISTS, $payload);
    }

    /** @param array<string, mixed> $query */
    public function contacts(string $listId, array $query = []): HttpResponseInterface
    {
        return $this->get($this->contactListPath($listId) . 'contacts/', $query);
    }

    /** @param array<string, mixed> $payload */
    public function createContact(string $listId, array $payload): HttpResponseInterface
    {
        return $this->post($this->contactListPath($listId) . 'contacts/', $payload);
    }

    /** @param array<string, mixed> $query */
    public function emailTemplates(array $query = []): HttpResponseInterface
    {
        return $this->get(self::EMAIL_TEMPLATES, $query);
    }

    public function emailTemplateUsage(string $templateId): HttpResponseInterface
    {
        return $this->get(self::EMAIL_TEMPLATES . rawurlencode($templateId) . '/usage/');
    }

    private function contactListPath(string $listId): string
    {
        return self::CONTACT_LISTS . rawurlencode($listId) . '/';
    }

    /** @param array<string, mixed> $query */
    private function get(string $path, array $query = []): HttpResponseInterface
    {
        $parts = [];
        foreach ($query as $key => $value) {
            foreach (is_array($value) ? $value : [$value] as $item) {
                if ($item === null) {
                    continue;
                }
                $parts[] = http_build_query([$key => $item], '', '&', PHP_QUERY_RFC3986);
            }
        }

        return $this->httpClient->get($parts === [] ? $path : $path . '?' . implode('&', $parts));
    }

    /** @param array<string, mixed> $payload */
    private function post(string $path, array $payload): HttpResponseInterface
    {
        return $this->httpClient->post($path, ['json' => $payload]);
    }
}
