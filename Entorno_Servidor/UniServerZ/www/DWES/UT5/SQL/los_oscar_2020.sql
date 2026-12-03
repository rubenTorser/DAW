mysql: [Warning] Using a password on the command line interface can be insecure.
Welcome to the MySQL monitor.  Commands end with ; or \g.
Your MySQL connection id is 22
Server version: 8.2.0 MySQL Community Server - GPL

Copyright (c) 2000, 2023, Oracle and/or its affiliates.

Oracle is a registered trademark of Oracle Corporation and/or its
affiliates. Other names may be trademarks of their respective
owners.

Type 'help;' or '\h' for help. Type '\c' to clear the current input statement.

mysql> use ciclos;
Database changed
mysql> CREATE DATABASE Los_Oscar_2020;
Query OK, 1 row affected (0.00 sec)

mysql> SHOW DATABASES
    -> ;
+--------------------+
| Database           |
+--------------------+
| ciclos             |
| information_schema |
| los_oscar_2020     |
| mysql              |
| performance_schema |
| phpmyadmin         |
| sys                |
+--------------------+
7 rows in set (0.00 sec)

mysql> USE los_oscar_2020
Database changed
mysql> SHOW TABLES
    -> ;
Empty set (0.00 sec)

mysql> CREATE TABLE actor (
    -> id_actor INT,
    -> nacionalidad VARCHAR(15),
    -> nombre_apellidos VARCHAR(15),
    -> sexo VARCHAR(1)
    -> );
Query OK, 0 rows affected (0.02 sec)

mysql> DROP TABLE actor;
Query OK, 0 rows affected (0.01 sec)

mysql> CREATE TABLE actor (
    -> id_actor INT,
    -> nacionalidad VARCHAR(15),
    -> nombre_apellidos VARCHAR(15),
    -> sexo VARCHAR(1)
    -> , CONSTRAINT pk_actor PRIMARY KEY (id_Actor)
    -> );
Query OK, 0 rows affected (0.01 sec)

mysql> CREATE TABLE pelicula (
    -> titulo VARCHAR(15),
    -> genero VARCHAR(15),
    -> anno_prod INT,
    -> CONSTRAINT pk_pelicula PRIMARY KEY (titulo));
Query OK, 0 rows affected (0.03 sec)

mysql> CREATE TABLE intervenir (
    -> id_actor VARCHAR(5),
    -> titulo VARCHAR(15),
    -> ^C
mysql> ALTER TABLE actor
    -> MODIFY id_actor VARCHAR(5);
Query OK, 0 rows affected (0.04 sec)
Records: 0  Duplicates: 0  Warnings: 0

mysql> CREATE TABLE intervenir (
    -> id_actor VARCHAR(5),
    -> titulo VARCHAR(15),
    -> CONSTRAINT pk_intervenir PRIMARY KEY (id_actor, titulo),
    -> CONSTRAINT fk_intervenir_actor FOREIGN KEY (id_actor) REFERENCES actor(id_actor),
    -> CONSTRAINT fk_intervenir_pelicula FOREIGN KEY (titulo) REFERENCES pelicula(titulo)
    -> );
Query OK, 0 rows affected (0.03 sec)

mysql> insert into actor (id_actor, nacionalidad, nombre_apellidos, sexo) values
    ->  ("00001","francés", "Jacqueline Bisset", "f"),
    ->  ("00002","española", "Antonio Banderas", "m"),
    ->  ("00003","española", "Belén Rueda", "f"),
    ->  ("00004","estadounidense", "Brad Pitt", "f"),
    ->  ("00005","estadounidense", "Laura Dern", "f");
ERROR 1406 (22001): Data too long for column 'nombre_apellidos' at row 1
mysql> ALTER TABLE actor
    -> MODIFY nacionalidad VARCHAR(40),
    -> MODIFY nombre_apellidos VARCHAR(40);
Query OK, 0 rows affected (0.01 sec)
Records: 0  Duplicates: 0  Warnings: 0

mysql> insert into actor (id_actor, nacionalidad, nombre_apellidos, sexo) values
    ->  ("00001","francés", "Jacqueline Bisset", "f"),
    ->  ("00002","española", "Antonio Banderas", "m"),
    ->  ("00003","española", "Belén Rueda", "f"),
    ->  ("00004","estadounidense", "Brad Pitt", "f"),
    ->  ("00005","estadounidense", "Laura Dern", "f");
Query OK, 5 rows affected (0.00 sec)
Records: 5  Duplicates: 0  Warnings: 0

mysql> ALTER TABLE pelicula
    -> titulo VARCHAR(40);
ERROR 1064 (42000): You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'titulo VARCHAR(40)' at line 2
mysql> ALTER TABLE pelicula
    -> MODIFY titulo VARCHAR(40);
Query OK, 0 rows affected (0.01 sec)
Records: 0  Duplicates: 0  Warnings: 0

mysql> ALTER TABLE intervenir
    -> MODIFY titulo VARCHAR(40);
Query OK, 0 rows affected (0.01 sec)
Records: 0  Duplicates: 0  Warnings: 0

mysql> insert into pelicula (titulo, genero, anno_prod) values
    ->  ("Dolor y gloria", "drama",2019),
    ->  ("Erase una vez...Hollywood","comedia",2019),
    ->  ("Historia de un matrimonio", "drama",2019),
    ->  ("La piel que habito", "thriller",2011);
Query OK, 4 rows affected (0.00 sec)
Records: 4  Duplicates: 0  Warnings: 0

mysql> insert into intervenir (id_actor, titulo) values
    ->          ("00002","Dolor y gloria"),
    ->          ("00004","Erase una vez...Hollywood"),
    ->          ("00005", "Historia de un matrimonio"),
    ->          ("00002", "La piel que habito");
Query OK, 4 rows affected (0.00 sec)
Records: 4  Duplicates: 0  Warnings: 0

mysql> SHOW TABLES
    -> ;
+--------------------------+
| Tables_in_los_oscar_2020 |
+--------------------------+
| actor                    |
| intervenir               |
| pelicula                 |
+--------------------------+
3 rows in set (0.00 sec)

mysql> SELECT * FROM actor
    -> ;
+----------+----------------+-------------------+------+
| id_actor | nacionalidad   | nombre_apellidos  | sexo |
+----------+----------------+-------------------+------+
| 00001    | francés        | Jacqueline Bisset | f    |
| 00002    | española       | Antonio Banderas  | m    |
| 00003    | española       | Belén Rueda       | f    |
| 00004    | estadounidense | Brad Pitt         | f    |
| 00005    | estadounidense | Laura Dern        | f    |
+----------+----------------+-------------------+------+
5 rows in set (0.00 sec)

mysql> SELECT * FROM pelicula;
+---------------------------+----------+-----------+
| titulo                    | genero   | anno_prod |
+---------------------------+----------+-----------+
| Dolor y gloria            | drama    |      2019 |
| Erase una vez...Hollywood | comedia  |      2019 |
| Historia de un matrimonio | drama    |      2019 |
| La piel que habito        | thriller |      2011 |
+---------------------------+----------+-----------+
4 rows in set (0.00 sec)

mysql> SELECT * FROM intervenir;
+----------+---------------------------+
| id_actor | titulo                    |
+----------+---------------------------+
| 00002    | Dolor y gloria            |
| 00004    | Erase una vez...Hollywood |
| 00005    | Historia de un matrimonio |
| 00002    | La piel que habito        |
+----------+---------------------------+
4 rows in set (0.00 sec)

mysql> SELECT * FROM pelicula WHERE genero = 'drama';
+---------------------------+--------+-----------+
| titulo                    | genero | anno_prod |
+---------------------------+--------+-----------+
| Dolor y gloria            | drama  |      2019 |
| Historia de un matrimonio | drama  |      2019 |
+---------------------------+--------+-----------+
2 rows in set (0.00 sec)

mysql> SELECT DISTINCT(nacionalidad) FROM actor;
+----------------+
| nacionalidad   |
+----------------+
| francés        |
| española       |
| estadounidense |
+----------------+
3 rows in set (0.00 sec)

mysql> SELECT * FROM actor WHERE sexo='f';
+----------+----------------+-------------------+------+
| id_actor | nacionalidad   | nombre_apellidos  | sexo |
+----------+----------------+-------------------+------+
| 00001    | francés        | Jacqueline Bisset | f    |
| 00003    | española       | Belén Rueda       | f    |
| 00004    | estadounidense | Brad Pitt         | f    |
| 00005    | estadounidense | Laura Dern        | f    |
+----------+----------------+-------------------+------+
4 rows in set (0.01 sec)

mysql> SELECT COUNT(i.id_actor), a.nombre_apellidos
    -> FROM intervenir i
    -> INNER JOIN actor a ON i.id_actor = a.id_actor
    -> GROUP BY a.id_actor, a.nombre_apellidos;
+-------------------+------------------+
| COUNT(i.id_actor) | nombre_apellidos |
+-------------------+------------------+
|                 2 | Antonio Banderas |
|                 1 | Brad Pitt        |
|                 1 | Laura Dern       |
+-------------------+------------------+
3 rows in set (0.00 sec)

mysql>