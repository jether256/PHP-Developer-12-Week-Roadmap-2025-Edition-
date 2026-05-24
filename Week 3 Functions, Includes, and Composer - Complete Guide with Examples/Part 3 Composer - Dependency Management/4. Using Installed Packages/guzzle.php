<?php
require_once 'vendor/autoload.php';

use GuzzleHttp\Client;

$client = new Client();

// GET request
$response = $client->get('https://api.github.com/users/octocat');
$data = json_decode($response->getBody(), true);

echo "GitHub User: " . $data['name'] . "<br>";
echo "Bio: " . $data['bio'] . "<br>";
echo "Followers: " . $data['followers'] . "<br>";

// POST request
$response = $client->post('https://jsonplaceholder.typicode.com/posts', [
    'json' => [
        'title' => 'My Post',
        'body' => 'This is the content',
        'userId' => 1
    ]
]);

echo "Post created with ID: " . json_decode($response->getBody())->id . "<br>";
?>