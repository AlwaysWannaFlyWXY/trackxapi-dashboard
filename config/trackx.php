<?php

return [
    'resources' => [
        'musics' => ['endpoint' => 'Musics', 'title' => 'Music', 'fields' => ['Name' => 'text', 'Description' => 'textarea', 'Duration' => 'number', 'AudioUrl' => 'url', 'CoverUrl' => 'url', 'ProfileUrl' => 'url', 'AlbumId' => 'uuid', 'IsDeleted' => 'boolean']],
        'albums' => ['endpoint' => 'Albums', 'title' => 'Albums', 'fields' => ['Name' => 'text', 'Description' => 'textarea', 'CoverUrl' => 'url', 'ProfileUrl' => 'url', 'IsDeleted' => 'boolean']],
        'artists' => ['endpoint' => 'Artists', 'title' => 'Artists', 'fields' => ['Name' => 'text', 'Description' => 'textarea', 'DateOfBirth' => 'datetime-local', 'ProfileUrl' => 'url', 'CoverUrl' => 'url', 'IsDeleted' => 'boolean']],
        'genres' => ['endpoint' => 'Genres', 'title' => 'Genres', 'fields' => ['Name' => 'text', 'Description' => 'textarea', 'IsDeleted' => 'boolean']],
        'playlists' => ['endpoint' => 'Playlists', 'title' => 'Playlists', 'fields' => ['Name' => 'text', 'UserId' => 'uuid']],
        'playlist-musics' => ['endpoint' => 'Playlistmusics', 'title' => 'Playlist tracks', 'fields' => ['PlaylistId' => 'uuid', 'MusicId' => 'uuid']],
        'favourites' => ['endpoint' => 'Favourites', 'title' => 'Favourites', 'fields' => ['UserId' => 'uuid', 'Type' => 'select:music,album,artist', 'RefrenceId' => 'uuid']],
        'music-artists' => ['endpoint' => 'Music_Artists', 'key' => 'Music_ArtistId', 'title' => 'Music artists', 'fields' => ['Music_Id' => 'uuid', 'Artist_Id' => 'uuid']],
        'music-genres' => ['endpoint' => 'Music_Genres', 'key' => 'Music_GenreId', 'title' => 'Music genres', 'fields' => ['Music_Id' => 'uuid', 'Genre_Id' => 'uuid']],
        'users' => ['endpoint' => 'Users', 'title' => 'App users', 'fields' => ['Name' => 'text', 'Email' => 'email', 'PhoneNo' => 'text', 'DateOfBirth' => 'datetime-local', 'Gender' => 'text', 'Password' => 'password', 'Picture' => 'url', 'IsBlocked' => 'boolean'], 'secret' => ['Password']],
        'cms-users' => ['endpoint' => 'CmsUsers', 'title' => 'CMS users', 'fields' => ['Name' => 'text', 'PhoneNumber' => 'text', 'AccessLevelId' => 'uuid', 'Email' => 'email', 'Password' => 'password', 'IsDeleted' => 'boolean', 'IsBanned' => 'boolean'], 'secret' => ['Password']],
        'access-levels' => ['endpoint' => 'AccessLevels', 'title' => 'Access levels', 'fields' => ['Name' => 'text', 'Description' => 'textarea', 'Roles' => 'json', 'Permissions' => 'json', 'IsDeleted' => 'boolean']],
        'login-logs' => ['endpoint' => 'Login_Logs', 'title' => 'CMS login logs', 'fields' => ['UserId' => 'uuid', 'IsDeleted' => 'boolean']],
    ],
];
