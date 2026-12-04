<?php

declare(strict_types=1);

namespace AmezmoCli\Api;

final class EnvironmentApi
{
    public function __construct(private readonly AmezmoClient $client) {}

    /** @return list<array<string, mixed>> */
    public function list(string $instanceId): array
    {
        return array_values($this->client->request('GET', '/instances/' . rawurlencode($instanceId) . '/environments'));
    }

    /** @return array<string, mixed> */
    public function get(string $instanceId, string $name): array
    {
        return $this->client->request('GET', '/instances/' . rawurlencode($instanceId) . '/environments/' . rawurlencode($name));
    }

    /**
     * @param array<string, mixed> $fields
     * @return array<string, mixed>
     */
    public function update(string $instanceId, string $name, array $fields): array
    {
        // The API silently ignores trusted_ssh_ips unless ssh_enabled is sent in the same request.
        if (array_key_exists('trusted_ssh_ips', $fields) && !array_key_exists('ssh_enabled', $fields)) {
            $fields['ssh_enabled'] = (bool) ($this->get($instanceId, $name)['ssh_enabled'] ?? false);
        }
        return $this->client->formRequest('PATCH', '/instances/' . rawurlencode($instanceId) . '/environments/' . rawurlencode($name), $fields);
    }
}
