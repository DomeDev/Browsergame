# Browsergame

Endlose Ideen aber nie fertiggestelt (geschweige wirklich angefangen). 


## Installation


```bash
bin/console doctrine:migrations:migrate 
bin/console doctrine:mapping:import 'Browsergame\Entity' annotation --path 'src/Entity'
bin/console make:entity --regenerate Browsergame

```