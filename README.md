# Wildberries API Data Parser 

Консольное приложение на Laravel для автоматического сбора, пагинации и синхронизации данных из API маркетплейса (доходы, продажи, заказы, склады) с сохранением в СУБД MySQL.

## Особенности реализации
* **Docker & Docker Compose**: Полное окружение (PHP 8.2 + MySQL 8.0) поднимается одной командой.
* **Rate Limit Bypass ("Вежливый парсинг")**: Реализованы задержки (`sleep`) между запросами страниц, что предотвращает блокировку IP-адреса сервером маркетплейса (ошибка `429 Too Many Requests`).
* **Оптимизация памяти**: Скрипт адаптирован под обработку больших объемов данных (140 000+ записей) без утечек ОЗУ (`Allowed memory size exhausted`).
* **Bulk Inserts**: Данные вставляются пачками (по 500 штук), снижая нагрузку на базу данных.

---

## Удаленная база данных (Для проверки)
Проект уже синхронизирован с облачной БД. Вы можете подключиться напрямую через любой клиент (DBeaver, DataGrip, Навигатор БД в VS Code/Cursor):

* **Host**: `bp56xcijdrnss3hiv6cy-mysql.services.clever-cloud.com`
* **Port**: `3306`
* **Database**: `bp56xcijdrnss3hiv6cy`
* **Username**: `u70kmv6qdujjlklg`
* **Password**: `Y6KSo54xxH8E3QNX47oN`

### Названия таблиц:
* `wb_incomes` — Поступления (Incomes)
* `wb_sales` — Продажи (Sales)
* `wb_orders` — Заказы (Orders)
* `wb_stocks` — Склады (Stocks)

---

## Локальное развертывание (Docker)

Если вы хотите запустить проект и поднять локальную копию БД:

1. **Клонируйте репозиторий**:
   ```bash
   git clone https://github.com/MatveyPianic/wb-parser
   cd wb-parser
