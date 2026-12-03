# Проект базы данных «Конференции.РФ»

## 1. Сущности

Основные таблицы:

- users — пользователи портала, включая администратора
- bookings — заявки на бронирование помещений
- reviews — отзывы о проведённых мероприятиях

Справочники (короткие списки вариантов):

- roles — роль пользователя: user или admin
- rooms — помещения: аудитория, коворкинг, кинозал
- payment_methods — способы оплаты: при очном посещении, переводом по СБП
- statuses — статусы заявки: Новая, Мероприятие назначено, Завершено

## 2. Поля, типы и ограничения

### roles
| Поле | Тип | Ограничения |
|------|-----|-------------|
| id | TINYINT UNSIGNED | PK, AUTO_INCREMENT |
| name | VARCHAR(20) | NOT NULL, UNIQUE |

### users
| Поле | Тип | Ограничения |
|------|-----|-------------|
| id | INT UNSIGNED | PK, AUTO_INCREMENT |
| login | VARCHAR(50) | NOT NULL, UNIQUE |
| password_hash | VARCHAR(255) | NOT NULL |
| full_name | VARCHAR(150) | NOT NULL |
| phone | VARCHAR(20) | NOT NULL |
| email | VARCHAR(100) | NOT NULL |
| role_id | TINYINT UNSIGNED | NOT NULL, FK → roles.id |
| created_at | DATETIME | NOT NULL, DEFAULT CURRENT_TIMESTAMP |

### rooms
| Поле | Тип | Ограничения |
|------|-----|-------------|
| id | TINYINT UNSIGNED | PK, AUTO_INCREMENT |
| name | VARCHAR(100) | NOT NULL, UNIQUE |

### payment_methods
| Поле | Тип | Ограничения |
|------|-----|-------------|
| id | TINYINT UNSIGNED | PK, AUTO_INCREMENT |
| name | VARCHAR(50) | NOT NULL, UNIQUE |

### statuses
| Поле | Тип | Ограничения |
|------|-----|-------------|
| id | TINYINT UNSIGNED | PK, AUTO_INCREMENT |
| name | VARCHAR(50) | NOT NULL, UNIQUE |

### bookings
| Поле | Тип | Ограничения |
|------|-----|-------------|
| id | INT UNSIGNED | PK, AUTO_INCREMENT |
| user_id | INT UNSIGNED | NOT NULL, FK → users.id |
| room_id | TINYINT UNSIGNED | NOT NULL, FK → rooms.id |
| payment_method_id | TINYINT UNSIGNED | NOT NULL, FK → payment_methods.id |
| status_id | TINYINT UNSIGNED | NOT NULL, FK → statuses.id |
| start_date | DATE | NOT NULL |
| created_at | DATETIME | NOT NULL, DEFAULT CURRENT_TIMESTAMP |

### reviews
| Поле | Тип | Ограничения |
|------|-----|-------------|
| id | INT UNSIGNED | PK, AUTO_INCREMENT |
| booking_id | INT UNSIGNED | NOT NULL, UNIQUE, FK → bookings.id |
| text | TEXT | NOT NULL |
| created_at | DATETIME | NOT NULL, DEFAULT CURRENT_TIMESTAMP |

## 3. Связи

1. Одна роль – много пользователей: users.role_id → roles.id
2. Один пользователь – много заявок: bookings.user_id → users.id
3. Одно помещение – много заявок: bookings.room_id → rooms.id
4. Один способ оплаты – много заявок: bookings.payment_method_id → payment_methods.id
5. Один статус – много заявок: bookings.status_id → statuses.id
6. Одна заявка – не более одного отзыва: reviews.booking_id → bookings.id (UNIQUE)

## 4. Схема связей

```text
roles            payment_methods     rooms            statuses
 id PK            id PK               id PK            id PK
 name UNIQUE      name UNIQUE         name UNIQUE      name UNIQUE
  |                  |                  |                |
  | 1:N              | 1:N              | 1:N            | 1:N
users                \                 |               /
 id PK                \                |              /
 login UNIQUE          +---------- bookings -----------+
 password_hash                       id PK
 full_name                           user_id FK -> users.id
 phone                               room_id FK -> rooms.id
 email                               payment_method_id FK
 role_id FK -> roles.id              status_id FK
  |                                  start_date DATE
  | 1:N (user_id)                    created_at
  +-------------------------------->   |
                                        | 1:1
                                     reviews
                                      id PK
                                      booking_id FK UNIQUE
                                      text
                                      created_at
```

## 5. Проверка на дублирование

- ФИО лежит только в users, в заявке только user_id.
- Название помещения лежит только в rooms, в заявке только room_id.
- Название статуса лежит только в statuses, в заявке только status_id.


# Дополнительное задание: запись клиентов в салон красоты

## Существительные

клиент, мастер, услуга, запись, статус записи, дата и время, цена, салон

## Таблицы

- clients — клиенты салона (id, full_name, phone, email)
- masters — мастера (id, full_name, specialization)
- services — справочник услуг (id, name, price, duration_min)
- master_services — какие услуги выполняет какой мастер (master_id, service_id)
- appointment_statuses — справочник статусов записи (id, name)
- appointments — записи клиентов (id, client_id, master_id, service_id, status_id, visit_at)

## Связи

1. Один клиент – много записей: appointments.client_id → clients.id
2. Один мастер – много записей: appointments.master_id → masters.id
3. Одна услуга – много записей: appointments.service_id → services.id
4. Один статус – много записей: appointments.status_id → appointment_statuses.id
5. Мастер выполняет много услуг, услугу выполняют много мастеров: связь через master_services