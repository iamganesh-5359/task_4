# PHP Blog CRUD Application

## Objective

A simple PHP and MySQL web application implementing CRUD operations with user authentication.

## Features

* User Registration
* User Login
* User Logout
* Password Hashing
* Session Management
* Create Posts
* View Posts
* Edit Posts
* Delete Posts

## Technologies Used

* PHP
* MySQL
* XAMPP
* HTML

## Database Name

blog

## Tables

### users

* id
* username
* password

### posts

* id
* title
* content
* created_at

## How to Run

1. Start Apache and MySQL in XAMPP.
2. Import/Create the database `blog`.
3. Create the tables `users` and `posts`.
4. Place project folder in `htdocs`.
5. Open `http://localhost/blog/`.



Database: blog

Table: users
-------------------
id
username
password

Table: posts
-------------------
id
title
content
created_at