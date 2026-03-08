### Instalacja
```
docker-compose up -d
```
```
docker-compose run app php bin/console doctrine:migrations:migrate
```
### Dokumentacja
[http://localhost:8080/api/doc](http://localhost:8080/api/doc)

### Architektura
Starałem się odseparować warstwy frameworku, aplikacji, domeny i infrastruktury.

Warstwa Framework zawiera Symfonowy Kontroler, który odwołuje się do warstwy aplikacji.<br />
Warstwa Aplikacja zawiera operacje CRUD, korzystając z danych domenowych.<br />
Warstwa Domena zawiera obiekty biznesowe.<br />
Warstwa Infrastruktura zawiera definicje encji oraz repozytoria Doctrinowe.

### Co nie zostało zrobione
1. Brakuje testów. Skupiłem się na architekturze i nie zdążyłem napisać testów. <br />
Widziałbym szczegółowe testy unitowe klas warstwy aplikacji oraz testy funkcjonalne dla happy pathów każdej metody kontrolera z warstwy frameworka

2. Brakuje paginacji w endpoincie zwracającym listę produktów.<br />
Paginacja w moim odczuciu powinna być zrobiona po stronie infrastruktury następnie przenieść za pomocą dtosa wyniki z danej strony oraz stronę do kontrolera przez warstwę aplikacji.

3. Brakuje obsługi współbieżności <br />
Jest to dla mnie nowy temat i nie zdążyłem go zgłębić w zakładanym czasie. 

