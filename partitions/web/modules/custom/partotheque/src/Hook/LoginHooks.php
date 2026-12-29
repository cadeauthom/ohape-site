<?php

declare(strict_types=1);

namespace Drupal\partotheque\Hook;

use Drupal\Component\Render\FormattableMarkup;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Url;
use Drupal\partotheque\Identity;
use Drupal\user\UserInterface;

/**
 * GDPR information note on the login page.
 */
final class LoginHooks {

  #[Hook('form_user_login_form_alter')]
  public function loginForm(array &$form): void {
    $form['name']['#title'] = 'Identifiant';
    if (Identity::flag('admin_link_only')) {
      // First, so that the refusal does not depend on the password: the
      // form never says whether an administrator password is right.
      array_unshift($form['#validate'], [self::class, 'linkOnly']);
    }
    $form['privacy'] = [
      '#type' => 'inline_template',
      '#weight' => 200,
      '#context' => ['contact' => Identity::contact(), 'orchestra' => Identity::orchestra(), 'host' => Identity::host()],
      '#cache' => ['tags' => ['config:system.site']],
      '#template' => <<<'TWIG'
<div class="privacy">
  <p>Accès réservé aux musiciens{% if orchestra %} de l’orchestre {{ orchestra }}{% endif %}. Pour obtenir un compte ou de l’aide : <a href="mailto:{{ contact }}">{{ contact }}</a>.</p>
  <details>
    <summary>Vos données personnelles</summary>
    <p>{{ orchestra ? 'L’orchestre ' ~ orchestra : 'L’association' }} enregistre votre prénom, votre nom, votre pupitre si vous l’indiquez, votre identifiant, votre adresse email, votre mot de passe (sous forme hachée, donc illisible) ainsi que les dates de votre dernière connexion, de votre dernière visite et du dernier lien de connexion envoyé. Ces données servent uniquement à donner aux adhérents l’accès aux partitions et à repérer les comptes inutilisés.</p>
    <p>Pour chaque partition, le site enregistre seulement le nombre total de téléchargements. L’hébergeur{% if host %}, {{ host }},{% endif %} conserve ses propres journaux techniques, comme la loi l’y oblige. Le seul cookie utilisé sert à rester connecté.</p>
    <p>Votre compte est conservé pendant votre adhésion, puis bloqué et supprimé. Pour consulter, corriger ou faire supprimer vos données, écrivez à <a href="mailto:{{ contact }}">{{ contact }}</a>. Vous pouvez aussi adresser une réclamation à la CNIL.</p>
  </details>
</div>
TWIG,
    ];
  }

  /**
   * 'admin_link_only' setting: administrators log in only by email link.
   *
   * A stolen or guessed password is then useless for the most powerful
   * accounts; the link (page /password) goes to the account's email address.
   */
  public static function linkOnly(array &$form, FormStateInterface $form_state): void {
    $name = trim((string) $form_state->getValue('name'));
    if ($name === '') {
      return;
    }
    $accounts = \Drupal::entityTypeManager()->getStorage('user')->loadByProperties(['name' => $name]);
    $account = reset($accounts);
    if ($account instanceof UserInterface && ((int) $account->id() === 1 || $account->hasRole('administrator'))) {
      // No password check at all (nor failed attempt counted).
      $form_state->setValue('pass', '');
      $form_state->setErrorByName('name', new FormattableMarkup('Ce compte se connecte seulement par un lien envoyé par email : <a href=":url">demander un lien de connexion</a>.', [
        ':url' => Url::fromRoute('user.pass')->toString(),
      ]));
    }
  }

}
