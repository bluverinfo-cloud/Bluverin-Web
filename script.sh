#!/bin/bash
(crontab -l | grep -v "/usr/bin/php /home/bluverin/web/artisan email:send-renewal-reminder") | crontab -
(crontab -l; echo "0 0 * * * /usr/bin/php /home/bluverin/web/artisan email:send-renewal-reminder") | crontab -
