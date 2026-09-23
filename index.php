<?php

$headerCSP = "Content-Security-Policy:".
        "connect-src 'self' ;". // XMLHttpRequest (AJAX request), WebSocket or EventSource.
        "default-src 'self';". // Default policy for loading html elements
        "frame-ancestors 'self' ;". //allow parent framing - this one blocks click jacking and ui redress
        "frame-src 'none';". // vaid sources for frames
        "media-src 'self' *.amedio.cz;". // vaid sources for media (audio and video html tags src)
        "object-src 'none'; ". // valid object embed and applet tags src
        "script-src 'none';". // allows js from self, jquery and google analytics.  Inline allows inline js
        "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com;";

header($headerCSP);
header("Referrer-Policy: strict-origin");
header("X-XSS-Protection: 1; mode=block");
header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");
header("X-Powered-By: amedio");
header("Strict-Transport-Security:max-age=63072000");
header("Feature-Policy: sync-xhr 'self' https://www.amedio.cz");

?><!doctype html>
<html lang="cs">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="./node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css?family=Raleway" rel="stylesheet">

    <style type="text/css">
      body {
        font-family: 'Raleway', sans-serif;
        background-color: #0033ff;
        color: #fff;
      }

      a {
        color: #fff;
        text-decoration: none;
        border-bottom: 1px solid #fff;
      }

      a:hover {
        color: #fff;
        text-decoration: none;
        border-bottom: none;
      }

      article {
        padding: 3rem;
      }

      article h1 {
        font-size: 1rem;
      }

      article h2 {
        font-size: 2rem;
      }

      footer {
          padding: 3rem;
      }
  
      @media only screen and (min-width: 700px) {
        article {
          padding: 4rem;
        }

        .headline {
          max-width: 50rem;
        }

        .body {
          max-width: 60rem;
        }

        article h1 {
          font-size: 2rem;
        }

        article h2 {
          font-size: 3.5rem;
        }

        footer {
          padding: 4rem;
        }
      }

    </style>

    <title>amedio group s. r. o.</title>
  </head>
  <body>
    <footer>
      amedio group s. r. o. (<a href="mailto:ahoj&#64;amedio.cz">ahoj&#64;<!---->amedio.cz</a>) &mdash; Kališnická 2889/16, 130 00 Praha 3, IČ: 28615760, DIČ: CZ28615760<br>
      <small>Firma je zapsána v obchodním rejstříku vedeném u rejstříkového soudu v Ostravě v odd. C a vl. č. 34869.</small>
    </footer>
  </body>
</html>
