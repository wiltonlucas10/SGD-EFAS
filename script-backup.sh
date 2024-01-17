#!/bin/bash
echo "Selecionando diretorio..."
cd /home/alferes/server/sgd

echo "Acessando container..."
echo "Criando Backup..."
#sudo docker-compose exec db mysqldump --user=root --lock-tables --databases new_sgd> /home/alferes/backup/$(date +\%Y-\%m-\%d_\%H\%M).sql
sudo docker-compose exec db mysqldump --user=root --lock-tables --databases new_sgd> /home/alferes/backup/$(date +\%d\%H\%M\%b\%g-\%a).sql
