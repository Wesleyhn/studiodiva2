<?php
/**
 * Entrar / Criar conta (design/08b - Criar conta.png)
 * Sobrescreve myaccount/form-login.php do WooCommerce.
 *
 * O cadastro pede nome, e-mail e WhatsApp; a senha é criada pelo link
 * que o WooCommerce envia por e-mail (opção "gerar senha" ativa).
 *
 * @version 9.9.0
 */
defined('ABSPATH') || exit;

$can_register = 'yes' === get_option('woocommerce_enable_myaccount_registration');
$generate_pw  = 'yes' === get_option('woocommerce_registration_generate_password');
$posted       = fn(string $key) => isset($_POST[$key]) && is_string($_POST[$key]) ? esc_attr(wp_unslash($_POST[$key])) : ''; // phpcs:ignore WordPress.Security.NonceVerification

do_action('woocommerce_before_customer_login_form');
?>

<header class="mx-auto max-w-[640px] text-center">
  <p class="eyebrow justify-center">Minha conta</p>
  <h1 class="mt-4 font-display text-h1 font-normal md:text-display-l"><?php echo $can_register ? 'Entre ou crie sua conta' : 'Entre na sua conta'; ?></h1>
  <p class="mt-3 text-body-l text-text-secondary">Acompanhe pedidos e salve seus endereços para comprar mais rápido.</p>
</header>

<div id="customer_login" class="sd-form mx-auto mt-10 grid max-w-[904px] items-start gap-6 <?php echo $can_register ? 'md:grid-cols-2' : 'max-w-[440px]'; ?>">
  <section class="sd-card">
    <h2 class="sd-card-title">Entrar</h2>

    <form class="woocommerce-form woocommerce-form-login login grid gap-5" method="post" novalidate>
      <?php do_action('woocommerce_login_form_start'); ?>

      <p class="woocommerce-form-row form-row">
        <label for="username">E-mail</label>
        <input type="text" class="woocommerce-Input input-text" name="username" id="username" autocomplete="username" placeholder="voce@email.com" value="<?php echo $posted('username'); // phpcs:ignore WordPress.Security.EscapeOutput ?>" required aria-required="true" />
      </p>
      <p class="woocommerce-form-row form-row">
        <label for="password">Senha</label>
        <input class="woocommerce-Input input-text" type="password" name="password" id="password" autocomplete="current-password" placeholder="••••••••" required aria-required="true" />
      </p>

      <?php do_action('woocommerce_login_form'); ?>

      <p class="form-row">
        <label class="woocommerce-form-login__rememberme flex cursor-pointer items-center gap-3 text-body-s text-text-secondary">
          <input class="check" name="rememberme" type="checkbox" id="rememberme" value="forever" /> <span>Lembrar de mim neste aparelho</span>
        </label>
      </p>

      <?php wp_nonce_field('woocommerce-login', 'woocommerce-login-nonce'); ?>
      <button type="submit" class="woocommerce-form-login__submit btn btn-primary btn-lg w-full" name="login" value="Entrar">Entrar</button>

      <p class="woocommerce-LostPassword lost_password">
        <a href="<?php echo esc_url(wp_lostpassword_url()); ?>" class="text-body-s text-text-secondary underline-offset-4 hover:text-text-primary hover:underline">Esqueci minha senha</a>
      </p>

      <?php do_action('woocommerce_login_form_end'); ?>
    </form>
  </section>

  <?php if ($can_register) : ?>
    <section class="sd-card">
      <h2 class="sd-card-title">Criar conta</h2>

      <form method="post" class="woocommerce-form woocommerce-form-register register grid gap-5" <?php do_action('woocommerce_register_form_tag'); ?>>
        <?php do_action('woocommerce_register_form_start'); ?>

        <p class="woocommerce-form-row form-row">
          <label for="reg_sd_name">Nome completo</label>
          <input type="text" class="woocommerce-Input input-text" name="sd_name" id="reg_sd_name" autocomplete="name" placeholder="Como você se chama?" value="<?php echo $posted('sd_name'); // phpcs:ignore WordPress.Security.EscapeOutput ?>" required aria-required="true" />
        </p>

        <?php if ('no' === get_option('woocommerce_registration_generate_username')) : ?>
          <p class="woocommerce-form-row form-row">
            <label for="reg_username">Nome de usuário</label>
            <input type="text" class="woocommerce-Input input-text" name="username" id="reg_username" autocomplete="username" value="<?php echo $posted('username'); // phpcs:ignore WordPress.Security.EscapeOutput ?>" required aria-required="true" />
          </p>
        <?php endif; ?>

        <p class="woocommerce-form-row form-row">
          <label for="reg_email">E-mail</label>
          <input type="email" class="woocommerce-Input input-text" name="email" id="reg_email" autocomplete="email" placeholder="voce@email.com" value="<?php echo $posted('email'); // phpcs:ignore WordPress.Security.EscapeOutput ?>" required aria-required="true" />
        </p>

        <p class="woocommerce-form-row form-row">
          <label for="billing_phone">WhatsApp</label>
          <input type="tel" class="woocommerce-Input input-text" name="sd_phone" id="billing_phone" autocomplete="tel" placeholder="(11) 90000-0000" value="<?php echo $posted('sd_phone'); // phpcs:ignore WordPress.Security.EscapeOutput ?>" required aria-required="true" />
        </p>

        <?php if (!$generate_pw) : ?>
          <p class="woocommerce-form-row form-row">
            <label for="reg_password">Senha</label>
            <input type="password" class="woocommerce-Input input-text" name="password" id="reg_password" autocomplete="new-password" required aria-required="true" />
          </p>
        <?php endif; ?>

        <?php do_action('woocommerce_register_form'); ?>

        <?php wp_nonce_field('woocommerce-register', 'woocommerce-register-nonce'); ?>
        <button type="submit" class="woocommerce-form-register__submit btn btn-primary btn-lg w-full" name="register" value="Criar conta">Criar conta</button>

        <p class="text-body-s text-text-secondary">
          <?php if ($generate_pw) : ?>Enviamos um link para você criar sua senha. <?php endif; ?>
          Seus dados são usados apenas para pedidos e agendamentos, conforme a
          <?php if (get_privacy_policy_url()) : ?>
            <a href="<?php echo esc_url(get_privacy_policy_url()); ?>" class="underline underline-offset-2 hover:text-text-primary" target="_blank">política de privacidade</a>.
          <?php else : ?>
            política de privacidade.
          <?php endif; ?>
        </p>

        <?php do_action('woocommerce_register_form_end'); ?>
      </form>
    </section>
  <?php endif; ?>
</div>

<?php do_action('woocommerce_after_customer_login_form'); ?>
