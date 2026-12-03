# Journal de suivi

## *Fichiers*

• TP N°1 : bin/intro.php

• TP N°2 : bin/stats.php

• TP N°3 : public/index.php

• TP N°4 : public/form.php

• TP N°5 : src/Task.php ; bin/demo.php

• TP N°6 : composer.json ; composer.lock ; .gitignore ; bin/demo.php

• TP N°7 : schema.sql ; bootstrap.php ; bin/init-db.php ; src/TaskRepository.php ; bin/database-demo.php

• TP N°8 : public/index.php

• TP N°9 : src/TaskRepository.php ; src/TaskService.php ; public/index.php et la traduction des valeurs HTTP all / todo / done vers null / false / true dans TaskService::list().

## *Notes utiles*

- Le form.php est repris du index.php (TP N°3), afin de garder une lisibilité optimale du code, et de pouvoir mieux différencier les 2 TP. Le form représente le TP N°4 et le index, le TP N°3.
- Le dossier `vendor/` et la base SQLite locale (`var/tasks.sqlite`) sont ignorés via `.gitignore` (régénération via `composer install` et `php bin/init-db.php`).
