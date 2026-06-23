# UniBite

## Overview

Students cook more than they can eat, and a lot of good food ends up in the bin. UniBite is a university project built to deal with exactly that. It's a points-based web app where students hand off their extra home-cooked meals instead of throwing them away.

A cook posts a meal with a pickup spot, a time window, and any allergens. Other students see what's nearby on a map, ask for a portion, go pick it up, and leave a rating afterwards. Points keep the whole thing fair without any money involved. Everyone starts with a small balance, points move around as meals get shared and claimed, and every change is written down so a balance always matches its history.

## Team

Three of us built this for a university course. Instead of slicing the work by layer (one person on the database, one on the front-end, and so on), we split it by feature. Each person took a whole part of the app and owned it from the database table all the way up to the screen the user sees.

The three slices were:

* Cook & Listings: posting meals, editing them, and the cook's inbox of incoming requests.
* Consumer & Discovery: the map feed, finding meals nearby, and the rating flow after a pickup.
* **Platform Foundation & Admin** (my part): the shared groundwork the other two were built on. More infos down below.

## Tech Stack

* Language: PHP 8, vanilla JavaScript, SQL
* Database: MySQL / MariaDB
* Mapping: Leaflet.js with OpenStreetMap (Nominatim for geocoding)
* Styling: CSS custom properties
* Tools: IntelliJ IDEA, XAMPP (Apache + MySQL), phpMyAdmin, Git

## My Contributions

My part was the **Platform Foundation & Admin** layer, basically setting up the core of the web app. That meant the MySQL database schema, the whole login system (register, login, logout), and the shared PHP includes everyone used (the database connection, the auth guard that protects pages, and the common helper functions).

The piece I'm happiest with is the points economy. Every change to a user's points goes through one audited `addPoints()` function that wraps the update in a transaction and writes a row into a `point_transactions` ledger. 

I also built the user profile page, the admin dashboard (read-only analytics) , and the small automation scripts that expire old listings and dock points from people who never rate their pickups. On the design side I set up the small token-based CSS foundation, a set of design variables and shared component styles reused across the app.

## How to Run

You'll need XAMPP (PHP 8+ and MySQL/MariaDB) and a browser.

1. Clone the repo into your XAMPP web root. The local folder has to be named `unibite`, because the app's paths are built around `/unibite/`:
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/lazourasdim-tech/UniBite.git unibite
   ```
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Set up the database. Go to phpMyAdmin (`http://localhost/phpmyadmin`) and import `docs/database.sql`. That creates the `unibite` database with all the tables and some seed data.
4. Check `includes/db.php`. The defaults (`root`, empty password, database `unibite`) already match a normal XAMPP setup, so you shouldn't need to change anything.
5. Make a fresh account at `http://localhost/unibite/register.php`. The seed users have placeholder password hashes, so they won't log in. Just register your own. If you want to see the admin dashboard, set `is_admin = 1` on your user in phpMyAdmin.
6. Open `http://localhost/unibite/` and you're in.
