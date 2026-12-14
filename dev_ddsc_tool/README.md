Installation
=========

- Installation von abhängiger Software
  - Oracle VirtualBox (https://www.virtualbox.org/wiki/Downloads)
  - Vagrant (https://www.vagrantup.com/downloads.html)
  - Vagrant Host Manager (`$ vagrant plugin install vagrant-hostmanager`)
  
- Projekteinrichtung
  - Projekt vom Repo ziehen
  - Konfigurationsdateien (`main-local.php` + `params-local.php`) in `common/`, `frontend/` und `console/` erstellen und Inhalt anhand Vorgabe in `main.php`und `params.php` befüllen
  - Datei `vagrant/config/vagrant-local.example.yml` als `vagrant-local.yml` kopieren und persönlichen GitHub API Token einfügen 

- Terminal
  - Terminal öffnen und in das Projekt-Verzeichnis wechseln
  - `$ git flow init`
  - `$ composer install`
  - `$ vagrant up` (frägt bei der ersten Ausführung nach deinem Passwort)
  

Arbeiten im Projekt
=========

### Browser

Das Projekt wird automatisch mit der URL http://datenschutztool.test konfiguriert. 

### MySQL Zugriff

Innerhalb der Vagrant Box wird MariaDB verwendet.

Zugreifen lässt sich auf die Datenbank (ohne SSH) über den lokalen Port 33140 (z. B. für Verbindung mit Sequel Pro).


[Logging](http://www.yiiframework.com/doc-2.0/guide-runtime-logging.html)

[Unit Test](https://github.com/yiisoft/yii2-app-advanced/blob/master/docs/guide/start-testing.md)


DIRECTORY STRUCTURE
-------------------

```
common
    config/              contains shared configurations
    mail/                contains view files for e-mails
    models/              contains model classes used in both backend and frontend
    tests/               contains tests for common classes    
console
    config/              contains console configurations
    controllers/         contains console controllers (commands)
    migrations/          contains database migrations
    models/              contains console-specific model classes
    runtime/             contains files generated during runtime
backend
    assets/              contains application assets such as JavaScript and CSS
    config/              contains backend configurations
    controllers/         contains Web controller classes
    models/              contains backend-specific model classes
    runtime/             contains files generated during runtime
    tests/               contains tests for backend application    
    views/               contains view files for the Web application
    web/                 contains the entry script and Web resources
frontend
    assets/              contains application assets such as JavaScript and CSS
    config/              contains frontend configurations
    controllers/         contains Web controller classes
    models/              contains frontend-specific model classes
    runtime/             contains files generated during runtime
    tests/               contains tests for frontend application
    views/               contains view files for the Web application
    web/                 contains the entry script and Web resources
    widgets/             contains frontend widgets
vendor/                  contains dependent 3rd-party packages
environments/            contains environment-based overrides
```
