#!/bin/sh
echo $(date);
cd /var/www/html/argogpl/radiMail4/
echo $(pwd);
NAME="$(date +"%y%m%d_%H%M")"
php readmail.php  &>> /var/www/html/argogpl/bodega/radiMail/$NAME-cron-sync.log 
