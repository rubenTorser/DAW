mysql: [Warning] Using a password on the command line interface can be insecure.
Welcome to the MySQL monitor.  Commands end with ; or \g.
Your MySQL connection id is 9
Server version: 8.2.0 MySQL Community Server - GPL

Copyright (c) 2000, 2023, Oracle and/or its affiliates.

Oracle is a registered trademark of Oracle Corporation and/or its
affiliates. Other names may be trademarks of their respective
owners.

Type 'help;' or '\h' for help. Type '\c' to clear the current input statement.

mysql> SHOW DATABASES;
+--------------------+
| Database           |
+--------------------+
| information_schema |
| mysql              |
| performance_schema |
| phpmyadmin         |
| sys                |
+--------------------+
5 rows in set (0.00 sec)

mysql> USE MYSQL;
Database changed
mysql> SHOW TABLES;
+------------------------------------------------------+
| Tables_in_mysql                                      |
+------------------------------------------------------+
| columns_priv                                         |
| component                                            |
| db                                                   |
| default_roles                                        |
| engine_cost                                          |
| func                                                 |
| general_log                                          |
| global_grants                                        |
| gtid_executed                                        |
| help_category                                        |
| help_keyword                                         |
| help_relation                                        |
| help_topic                                           |
| innodb_index_stats                                   |
| innodb_table_stats                                   |
| ndb_binlog_index                                     |
| password_history                                     |
| plugin                                               |
| procs_priv                                           |
| proxies_priv                                         |
| replication_asynchronous_connection_failover         |
| replication_asynchronous_connection_failover_managed |
| replication_group_configuration_version              |
| replication_group_member_actions                     |
| role_edges                                           |
| server_cost                                          |
| servers                                              |
| slave_master_info                                    |
| slave_relay_log_info                                 |
| slave_worker_info                                    |
| slow_log                                             |
| tables_priv                                          |
| time_zone                                            |
| time_zone_leap_second                                |
| time_zone_name                                       |
| time_zone_transition                                 |
| time_zone_transition_type                            |
| user                                                 |
+------------------------------------------------------+
38 rows in set (0.00 sec)

mysql> CREATE DATABASE ciclos;
Query OK, 1 row affected (0.00 sec)

mysql> USE ciclos;
Database changed
mysql> CREATE TABLE curso (
    -> id_curso INT,
    -> deno VARCHAR(15),
    -> CONSTRAINT pk_curso PRIMARY KEY (id_curso));
Query OK, 0 rows affected (0.01 sec)

mysql> CREATE TABLE alumno (
    -> id_al INT,
    -> nombre VARCHAR(15),
    -> edad INT,
    -> id_curso INT,
    -> CONSTRAINT pk_alumno PRIMARY KEY (id_al),
    -> CONSTRAINT fk_alumno_curso FOREIGN KEY (id_curso) REFERENCES curso(id_curso));
Query OK, 0 rows affected (0.04 sec)

mysql> INSERT INTO curso (
    -> id_curso, deno) VALUES
    -> (1, 'DAW1'),
    -> (2, 'DAW2'),
    -> (3, 'DAW3'),
    -> (4, 'DAW4'));
ERROR 1064 (42000): You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near ')' at line 6
mysql> id_curso, deno) VALUES
    -> (1, 'DAW1'),
    -> (2, 'DAW2'),
    -> (3, 'DAW3'),
    -> (4, 'DAW4'));
ERROR 1064 (42000): You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'id_curso, deno) VALUES
(1, 'DAW1'),
(2, 'DAW2'),
(3, 'DAW3'),
(4, 'DAW4'))' at line 1
mysql> INSERT INTO curso (
    -> id_curso, deno) VALUES
    -> (1, 'DAW1'),
    -> (2, 'DAW2'),
    -> (3, 'DAW3'),
    -> (4, 'DAW4'));
ERROR 1064 (42000): You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near ')' at line 6
mysql> INSERT INTO curso (
    -> id_curso,deno) VALUES
    -> (1,'DAW1'),
    -> (2,'DAW2'),
    -> (3,'DAW3'),
    -> (4,'DAW4'));
ERROR 1064 (42000): You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near ')' at line 6
mysql> INSERT INTO curso (
    ->     -> id_curso,deno) VALUES
    ->     -> (1,'DAW1'),
    ->     -> (2,'DAW2'),
    ->     -> (3,'DAW3'),
    -> (4,'DAW4');
ERROR 1064 (42000): You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near '-> id_curso,deno) VALUES
    -> (1,'DAW1'),
    -> (2,'DAW2'),
    -> (3,'DAW3')' at line 2
mysql> INSERT INTO curso (
    -> id_curso,deno) VALUES
    -> (1, 'DAW1'),
    -> (2, 'DAW2'),
    -> (3, 'DAW3'),
    -> (4, 'DAW4');
Query OK, 4 rows affected (0.00 sec)
Records: 4  Duplicates: 0  Warnings: 0

mysql> INSERT INTO alumno VALUES (1, 'PEDRO', 23, 1), (2, 'JUAN', 27, 3), (3, 'RUBEN', 25, 4);
Query OK, 3 rows affected (0.00 sec)
Records: 3  Duplicates: 0  Warnings: 0

mysql>