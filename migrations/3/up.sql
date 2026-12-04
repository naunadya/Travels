insert into hotels (hotel, cityid, countryid, stars, coast) values
 ("Cristal", (select id from cities where city = 'Казань'), (select id from countries where country = 'Россия'), 5, 20000),
  ("Татарстан", (select id from cities where city = 'Казань'), (select id from countries where country = 'Россия'),3 , 6000),
  ("Russia", (select id from cities where city = 'Москва'), (select id from countries where country = 'Россия'), 5, 30000),
 ("Пушкин", (select id from cities where city = 'Москва'), (select id from countries where country = 'Россия'),4 , 10000);
