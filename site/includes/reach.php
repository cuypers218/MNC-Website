<?php
/**
 * One place that adds a signup to Cece's Hostinger Reach list.
 *
 * 2026-12-03: Reach retired the old /contacts and /segments/{id}/contacts
 * addresses (they return 404), so every form that used them had silently
 * stopped adding people to the list since June 2026. Contacts now go to the
 * profile, and tags replace segments for "where did this person sign up".
 * Tags were created in Reach on 2026-12-03; their ids are below.
 */
require_once __DIR__ . '/config.php';

const MNC_REACH_PROFILE = 'c35b23af-4088-4bb8-b52d-51f4f7694c73';

const MNC_REACH_TAGS = [
    'quiz-nester'   => '6b409053-c62b-4f6d-a393-f675fc706e76',
    'quiz-busyer'   => '690ee6c2-cc60-4159-bbfa-64d4c23ee772',
    'quiz-wonderer' => '94ccd31c-5198-4d1e-af71-bf4ea23b9622',
    'someday-list'  => 'c69b99a9-643d-467e-8c9b-ccc32675d149',
    'coloring'      => '5418469d-e0f9-4fac-aae7-1b54399ee47d',
    '6pm'           => '01febb9a-2c6f-49ba-9519-6b82ca415650',
    'newsletter'    => '25211f66-bd41-417e-a19d-b470ff872d6c',
    'garage-sale'   => '9399cb6d-59cd-4964-b178-2b9cebcb8627',
    'cooking'       => 'e09d0bea-518e-4c19-ab26-cc530597fbf5',
    'hub-member'    => '9351eb82-a9ce-4eb7-a639-f1274a65d61d',
];

/** Adds (or updates) a contact with one tag. Returns true when Reach accepted it. */
function mnc_reach_add(string $email, string $tagKey, string $name = '', string $note = ''): bool {
    $body = ['email' => $email];
    if ($name !== '') $body['name'] = $name;
    if ($note !== '') $body['note'] = mb_substr($note, 0, 250);
    if (isset(MNC_REACH_TAGS[$tagKey])) $body['tag_uuids'] = [MNC_REACH_TAGS[$tagKey]];

    $ch = curl_init('https://developers.hostinger.com/api/reach/v1/profiles/' . MNC_REACH_PROFILE . '/contacts');
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($body),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_HTTPHEADER     => [
            'Authorization: Bearer ' . REACH_API_KEY,
            'Content-Type: application/json',
            'Accept: application/json',
        ],
    ]);
    $response = curl_exec($ch);
    $code     = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $ok = $code >= 200 && $code < 300;
    if (!$ok) error_log("Reach add failed ($tagKey, HTTP $code): " . substr((string)$response, 0, 300));
    return $ok;
}
