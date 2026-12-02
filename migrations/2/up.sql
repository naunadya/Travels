insert into cities (city, countryid) values
 ("Москва", (select id from countries where country = 'Россия')),
  ("Казань", (select id from countries where country = 'Россия')) ,
    ("Нижнекамск", (select id from countries where country = 'Россия'));