rm ../bodega/tmp/radimail/ -rf
mkdir ../bodega/tmp/radimail/
echo "Bodega Limpia"
psql -h 192.168.52.6 -U usrorfeo -d orfeo -f updateDB.sql

