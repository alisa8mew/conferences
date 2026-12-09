SET NAMES utf8mb4;
USE conferences;

INSERT INTO roles (name) VALUES ('user'), ('admin');
INSERT INTO rooms (name) VALUES ('Аудитория'), ('Коворкинг'), ('Кинозал');
INSERT INTO payment_methods (name) VALUES ('При очном посещении'), ('Переводом по СБП');
INSERT INTO statuses (name) VALUES ('Новая'), ('Мероприятие назначено'), ('Завершено');