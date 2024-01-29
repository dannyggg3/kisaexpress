UPDATE `settings` SET `payload` = '7.2' WHERE `settings`.`name` = 'current_version';

INSERT INTO `settings` (`group`, `name`,  `locked`, `payload` ,`created_at`, `updated_at`) VALUES ('notifications', 'whatsapp', 0 , `false`, current_timestamp(), current_timestamp());
INSERT INTO `settings` (`group`, `name`,  `locked`, `payload` ,`created_at`, `updated_at`) VALUES ('general', 'base_country_code', 0 , 1, current_timestamp(), current_timestamp());


CREATE TABLE receivers (
id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(30) NOT NULL,
country_code VARCHAR(30) NOT NULL,
reciver_address VARCHAR(30) NOT NULL,
receiver_mobile VARCHAR(30) NOT NULL,
is_archived tinyint(30) DEFAULT '0',
user_id tinyint(30) NOT NULL,
branch_id tinyint(30) NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP

);


COMMIT;


