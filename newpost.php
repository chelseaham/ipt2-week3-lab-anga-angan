<?php
declare(strict_types=1);
function h($value): string { return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function apiGetUsers(): array
{
    $ch = curl_init('https://jsonplaceholder.typicode.com/users');
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10, CURLOPT_CONNECTTIMEOUT => 5]);
    $body = curl_exec($ch); $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
    return [$body, $status];
}
$message = ''; $responseData = null; $status = null; $title = ''; $postBody = ''; $selectedUser = 1;
[$usersBody, $usersStatus] = apiGetUsers();
$users = $usersStatus === 200 ? json_decode((string) $usersBody, true) : [];
$users = is_array($users) ? $users : [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim((string) ($_POST['title'] ?? ''));
    $postBody = trim((string) ($_POST['body'] ?? ''));
    $submittedUser = filter_var($_POST['userId'] ?? null, FILTER_VALIDATE_INT);
    if ($submittedUser !== false && $submittedUser !== null) { $selectedUser = (int) $submittedUser; }
    if ($title === '' || $postBody === '') { $message = 'Please enter both a title and a body.'; }
    elseif ($submittedUser === false || $submittedUser === null || $submittedUser < 1 || $submittedUser > 10) { $message = 'Please select a user from 1 to 10.'; }
    else {
        $payload = ['title' => $title, 'body' => $postBody, 'userId' => (int) $submittedUser];
        $ch = curl_init('https://jsonplaceholder.typicode.com/posts');
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_POST => true, CURLOPT_POSTFIELDS => json_encode($payload), CURLOPT_HTTPHEADER => ['Content-Type: application/json; charset=UTF-8', 'Accept: application/json'], CURLOPT_TIMEOUT => 10, CURLOPT_CONNECTTIMEOUT => 5]);
        $response = curl_exec($ch); $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
        if ($status === 201) { $message = '201 Created - the API accepted your post.'; $responseData = json_decode((string) $response, true); }
        elseif ($status === 0) { $message = 'Could not reach the API (status 0). Check your internet connection and try again.'; }
        else { $message = "The API returned status $status. Your post was not accepted."; }
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Create a Post</title>
<style>body{font:16px/1.5 Arial,sans-serif;max-width:700px;margin:30px auto;padding:0 18px;color:#111}h1{color:#174b79}.card{background:#fff;border:1px solid #bbb;padding:20px}label{display:block;font-weight:bold;margin-top:14px}input,textarea,select{box-sizing:border-box;width:100%;padding:9px;margin-top:5px;border:1px solid #999;border-radius:3px;font:inherit}button{margin-top:16px;background:#174b79;color:#fff;border:0;border-radius:4px;padding:10px 15px;font:inherit;cursor:pointer}a{color:#075ca8}.notice{padding:12px;background:#fff3df;border-left:4px solid #c56a00;overflow-wrap:anywhere}</style></head><body>
<p><a href="users.php">&larr; Back to users</a></p><h1>Create a Post</h1>
<?php if ($message !== ''): ?><div class="notice"><p><?= h($message) ?></p><?php if ($status === 201 && is_array($responseData)): ?><pre><?= h(json_encode($responseData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) ?></pre><?php endif; ?></div><?php endif; ?>
<?php if ($usersStatus !== 200): ?><p class="notice">Could not load the user list (status <?= (int) $usersStatus ?>). Check your connection and reload.</p><?php endif; ?>
<form class="card" method="post" action="newpost.php">
<label for="title">Title</label><input id="title" name="title" type="text" required value="<?= h($title) ?>">
<label for="body">Body</label><textarea id="body" name="body" rows="6" required><?= h($postBody) ?></textarea>
<label for="userId">User</label><select id="userId" name="userId" required><?php foreach ($users as $user): $id = (int) ($user['id'] ?? 0); ?><option value="<?= $id ?>" <?= $selectedUser === $id ? 'selected' : '' ?>><?= $id ?> - <?= h($user['name'] ?? 'User') ?></option><?php endforeach; ?></select>
<button type="submit">Send post</button></form></body></html>

