#!/bin/sh
echo $(date);
cd /var/www/html/argogpl/radiMail4/
echo $(pwd);
php readmail.php 
