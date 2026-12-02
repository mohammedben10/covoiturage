# Traces IA

- **Outils utilisés** : Claude (Anthropic).
- **Contenu de l'archive** : Conversations retraçant la conception du projet, la création du modèle Doctrine, la mise en place de Docker, et l'écriture des services.
- **3 leçons apprises** :
  1. L'IA génère parfois du code qui ne respecte pas la casse des namespaces sous Linux/Docker, il faut toujours valider avec `debug:router`.
  2. Les tests unitaires (PHPUnit) sont rapides à générer, mais il faut vérifier que les assertions correspondent au besoin métier.
  3. L'IA est excellente pour le boilerplate (EasyAdmin, formulaires Symfony), ce qui laisse plus de temps pour la logique métier.