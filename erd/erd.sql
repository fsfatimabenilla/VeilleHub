
Enum categorie_sujet {
  front
  back
  bdd
  outils
  soft_skills
}

Table formateurs {
  id int [pk, increment]
  nom_complet varchar(100) [not null]
  email varchar(150) [not null, unique]
}

Table sujets {
  id int [pk, increment]
  titre varchar(150) [not null]
  categorie categorie_sujet [not null]
  difficulte tinyint [not null, note: '1, 2 ou 3']
  description text [null]
  date_creation date [not null, default: `CURRENT_DATE`]
  formateur_id int [not null]
}

Table apprenants {
  id int [pk, increment]
  nom_complet varchar(100) [not null]
  email varchar(150) [not null, unique]
  nom_classe varchar(10) [not null, default: 'A1']
}

Table presentations {
  id int [pk, increment]
  apprenant_id int [not null]
  sujet_id int [not null]
  date_presentation date [not null]
  note decimal(4,2) [null]
  feedback text [null]

  indexes {
    (apprenant_id, sujet_id) [unique]
  }
}

Ref: sujets.formateur_id > formateurs.id [delete: restrict]

Ref: presentations.apprenant_id > apprenants.id [delete: cascade]

Ref: presentations.sujet_id > sujets.id [delete: restrict]
