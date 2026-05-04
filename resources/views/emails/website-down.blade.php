<!DOCTYPE html>
<html>
<head>
    <title>Website Down Alert</title>
</head>
<body>
    <h1>Website Down Alert</h1>
    <p>The website <strong>{{ $website->url }}</strong> is currently down.</p>
    <p>Please check the website status and resolve any issues.</p>
    <p>Client: {{ $website->client->email }}</p>
</body>
</html>