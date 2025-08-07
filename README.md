API Notification v2.0
=

### Install

1. Clone the repository <br>
   `git clone https://git.dhl.com/EXPAM-CRA10/express-api-events.git`

2. Move to your project directory <br>
   `cd api-events`

3. Generate **.env.local** file *(if it doesn't exist)* <br>
   `php -r "file_exists('.env.local') || copy('.env.local.example', '.env.local');"`

4. Create a copy of the **docker-compose.yml.example** file and rename to **docker-compose.yml** <br>

5. Adjust the content of the **docker-compose.yml** file according to your development environment

6. Define environment settings in the **.env.local** file <br>
    ```
    DATABASE_URL=driver://user:password@host:port/dbname
    ```

7. Create database *(if it doesn't exist)* <br>
   `php bin/console doctrine:database:create`

8. Create the DB schema <br>
   `php bin/console doctrine:migrations:migrate -n`

9. Load initial data <br>
   `php bin/console doctrine:fixtures:load -n`

### License
[MIT license](https://opensource.org/licenses/MIT).