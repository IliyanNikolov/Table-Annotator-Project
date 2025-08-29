CREATE DATABASE tables;

USE tables;

CREATE TABLE users (
    user_id INTEGER NOT NULL,
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    username VARCHAR(255) NOT NULL
) ENGINE = InnoDB CHARSET=utf8;

ALTER TABLE users
    ADD PRIMARY KEY (user_id),
    ADD UNIQUE KEY email (email),
    MODIFY user_id INTEGER UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

INSERT INTO users (email, password, username) VALUES
('123@123', '123123', 'user123'),
('456@456', '456456', 'user456'),
('789@789', '789789', 'user789');



CREATE TABLE table_names (
    table_id INTEGER NOT NULL,
    file_name VARCHAR(255) NOT NULL
);

ALTER TABLE table_names
    ADD PRIMARY KEY (table_id),
    ADD UNIQUE KEY file_name (file_name),
    MODIFY table_id INTEGER UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;



CREATE TABLE tables_users (
    user_id INTEGER UNSIGNED NOT NULL,
    table_id INTEGER UNSIGNED NOT NULL
);

ALTER TABLE tables_users
    ADD PRIMARY KEY (user_id, table_id),
    ADD CONSTRAINT constraint1 FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    ADD CONSTRAINT constraint2 FOREIGN KEY (table_id) REFERENCES table_names(table_id) ON DELETE CASCADE;
