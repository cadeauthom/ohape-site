<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Hook;

use Drupal\Core\Hook\Attribute\Hook;

/**
 * Note d'information RGPD sur la page de connexion.
 */
final class LoginHooks {

  private const CONTACT = 'ohape91@gmail.com';

  #[Hook('form_user_login_form_alter')]
  public function loginForm(array &$form): void {
    $form['name']['#title'] = 'Identifiant';
    $form['privacy'] = [
      '#type' => 'inline_template',
      '#weight' => 200,
      '#context' => ['contact' => self::CONTACT],
      '#template' => <<<'TWIG'
<div class="privacy">
  <p>Accès réservé aux musiciens de l’OHAPE. Pour obtenir un compte ou de l’aide : <a href="mailto:{{ contact }}">{{ contact }}</a>.</p>
  <details>
    <summary>Vos données personnelles</summary>
    <p>L’OHAPE enregistre votre prénom, votre nom, votre pupitre si vous l’indiquez, votre identifiant, votre adresse email, votre mot de passe (sous forme hachée, donc illisible) ainsi que les dates de votre dernière connexion et de votre dernière visite. Ces données servent uniquement à donner aux adhérents l’accès aux partitions et à repérer les comptes inutilisés.</p>
    <p>Le site compte combien de fois chaque partition est téléchargée, sans enregistrer par qui. L’hébergeur, OVHcloud, conserve ses propres journaux techniques, comme la loi l’y oblige. Le seul cookie utilisé sert à rester connecté.</p>
    <p>Votre compte est conservé pendant votre adhésion, puis bloqué et supprimé. Pour consulter, corriger ou faire supprimer vos données, écrivez à <a href="mailto:{{ contact }}">{{ contact }}</a>. Vous pouvez aussi adresser une réclamation à la CNIL.</p>
  </details>
</div>
TWIG,
    ];
  }

}
