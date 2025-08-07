#!/bin/bash

php bin/console cache:clear
php bin/console doctrine:migrations:migrate -n
