<?php
/**
 * Template Name: Lost Password
 */

// HANDLE LOGIC
$errors = new WP_Error();
$success = false;

if (isset($_POST['user_login'])) {
    $user_login = $_POST['user_login'];

    if (empty($user_login)) {
        $errors->add('empty_username', __('Introduïu un nom d\'usuari o correu electrònic.'));
    } else {
        $user_data = get_user_by('login', $user_login);
        if (!$user_data && is_email($user_login)) {
            $user_data = get_user_by('email', $user_login);
        }

        if (!$user_data) {
            $errors->add('invalid_username', __('No s\'ha trobat cap usuari amb aquest nom d\'usuari o correu electrònic.'));
        } else {
            $user_login = $user_data->user_login;
            $user_email = $user_data->user_email;
            $allow = apply_filters('allow_password_reset', true, $user_data->ID);

            if (!$allow) {
                $errors->add('no_password_reset', __('No es permet restablir la contrasenya per a aquest usuari.'));
            } else if (is_wp_error($allow)) {
                $errors = $allow;
            } else {
                $retrieve_password = retrieve_password($user_login);
                if (is_wp_error($retrieve_password)) {
                    $errors = $retrieve_password;
                } else {
                    $success = true;
                }
            }
        }
    }
}

// DYNAMIC BG
$bg_url = 'https://applicodes.com/newtorresever/wp-content/uploads/2025/12/foto-4.3.1.1-scaled.jpg';

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php _e('Restablir Contrasenya'); ?> | <?php bloginfo('name'); ?></title>
    
    <!-- Bootstrap & Google Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #0c2c67;
            --accent-color: #c5a059;
        }
        
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Outfit', sans-serif;
            overflow: hidden;
        }
        
        .bg-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('<?php echo esc_url($bg_url); ?>') no-repeat center center;
            background-size: cover;
            filter: brightness(0.7);
            z-index: -1;
        }
        
        .lost-container {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: hsl(0deg 0% 0% / 20%);
        }
        
        .lost-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 450px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: fadeInUp 0.8s ease-out;
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .brand-logo {
            font-size: 28px;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 30px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        
        .lost-card h2 {
            font-size: 24px;
            color: #333;
            margin-bottom: 10px;
        }
        
        .lost-card p {
            color: #666;
            font-size: 15px;
            margin-bottom: 25px;
        }
        
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #ddd;
            margin-bottom: 20px;
        }
        
        .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(197, 160, 89, 0.2);
        }
        
        .btn-submit {
            background: transparent;
            color: #8d4d2d;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
            border: 1px solid #8d4d2d;
        }
        
        .btn-submit:hover {
            background: #8d4d2d;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(12, 44, 103, 0.3);
        }
        
        .back-link {
            display: block;
            margin-top: 20px;
            color: #888;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s;
        }
        
        .back-link:hover {
            color: var(--primary-color);
        }
        
        .alert {
            font-size: 14px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: left;
        }
    </style>
</head>
<body>

    <div class="bg-overlay"></div>

    <div class="lost-container">
        <div class="lost-card">
            <!-- <div class="brand-logo">TORRE SEVER</div> -->
            
            <?php if ($success) : ?>
                <div class="alert alert-success">
                    <?php _e('T\'hem enviat un correu electrònic amb les instruccions per restablir la contrasenya.'); ?>
                </div>
                <p><?php _e('Comproveu la vostra safata d\'entrada.'); ?></p>
                <a href="<?php echo home_url('/login/'); ?>" class="btn btn-submit" style="text-decoration:none; display:inline-block;"><?php _e('Tornar a l\'Inici'); ?></a>
            <?php else : ?>
                <h2><?php _e('Has oblidat la contrasenya?'); ?></h2>
                <p><?php _e('No et preocupis. Introdueix el teu correu i t\'enviarem un enllaç per crear-ne una de nova.'); ?></p>

                <?php if ($errors->get_error_code()) : ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors->get_error_messages() as $error) : ?>
                            <div><?php echo $error; ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <input type="text" name="user_login" id="user_login" class="form-control" placeholder="<?php _e('Usuari o Correu Electrònic'); ?>" required>
                    </div>
                    <button type="submit" class="btn-submit"><?php _e('Enviar enllaç'); ?></button>
                </form>
            <?php endif; ?>

            <a href="<?php echo home_url('/login/'); ?>" class="back-link">
                <i class="fas fa-arrow-left me-1"></i> <?php _e('Tornar a la pàgina d\'inici'); ?>
            </a>
        </div>
    </div>

    <!-- FontAwesome -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
