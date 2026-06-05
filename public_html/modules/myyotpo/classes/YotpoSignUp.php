<?php
/**
 * 2024 Jorge Vargas.
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the End User License Agreement (EULA)
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade PrestaShop to newer
 * versions in the future. If you wish to customize module for your
 * needs please refer to http://www.prestashop.com for more information.
 *
 * @author    Jorge Vargas <https://addons.prestashop.com/en/2_community-developer?contributor=3167>
 * @copyright 2012-2024 Jorge Vargas
 * @license   End User License Agreement (EULA)
 *
 * @see      http://addons.prestashop.com/es/2_community?contributor=3167
 *
 * @version   1.0
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

class YotpoSignUp extends HttpClient
{
    /**
     * @param string $email
     *
     * @return array $response or boolean false
     */
    public static function checkIfB2cUser($email)
    {
        if (!Validate::isEmail($email)) {
            return false;
        }

        $url = self::YOTPO_API_URL . 'users/find_by_type_and_email.json';
        $params = [
            'type' => 'b2c',
            'email' => $email,
        ];

        $response = static::executeApi($url, $params, 'GET');

        if (is_array($response)) {
            return $response;
        }

        return false;
    }

    /**
     * @param string $email
     *
     * @return array $response or boolean false
     */
    public static function checkEmailAvailability($email)
    {
        if (!Validate::isEmail($email)) {
            return false;
        }

        $url = self::YOTPO_API_URL . 'apps/check_availability';
        $params = [
            'model' => 'user',
            'field' => 'email',
            'value' => $email,
        ];

        $response = static::executeApi($url, $params, 'POST');

        if (is_array($response)) {
            return $response;
        }

        return false;
    }

    /**
     * @return array $response or boolean false
     */
    public static function createAcountPlatform(string $shopUrl, string $apiKey, string $accessToken)
    {
        $url = self::YOTPO_API_URL . 'apps/' . $apiKey . '/account_platform';
        $params = [
            'utoken' => $accessToken(),
            'account_platform' => [
                'platform_type_id' => 8,
                'shop_domain' => $shopUrl,
            ],
        ];

        $response = static::executeApi($url, $params, 'POST');

        if (is_array($response)) {
            return $response;
        }

        return false;
    }

    /**
     * @param intval $id
     * @param array $params
     * @param string $shopUrl
     *
     * @return array $response or boolean false
     */
    public static function createUserMigration(string $id, array $params, string $shopUrl)
    {
        if (!Validate::isNullOrUnsignedId($id) || !count($params)) {
            return false;
        }

        $url = self::YOTPO_API_URL . 'users/' . $id . '/migration';
        $params['account'] = [
            'url' => $shopUrl,
            'custom_platform_name' => null,
            'install_step' => 8,
            'account_platform' => [
                'shop_domain' => $shopUrl,
                'platform_type_id' => 8,
            ],
        ];

        $response = static::executeApi($url, ['data' => $params], 'POST');

        if (is_array($response)) {
            return $response;
        }

        return false;
    }

    /**
     * @param intval $id
     *
     * @return array $response or boolean false
     */
    public static function notifyUserMigration($id)
    {
        if (!Validate::isNullOrUnsignedId($id)) {
            return false;
        }

        $url = self::YOTPO_API_URL . 'users/' . $id . '/migration/notify';
        $response = static::executeApi($url, [], 'GET');

        if (is_array($response)) {
            return $response;
        }

        return false;
    }

    public static function register(string $email, string $name, string $password, string $shopUrl)
    {
        if (!Validate::isEmail($email) || !Validate::isName($name) || !YotpoHelper::isPasswd($password)) {
            return false;
        }

        $url = self::YOTPO_API_URL . 'users.json';
        $params = [
            'install_step' => 'done',
            'user' => [
                'email' => $email,
                'display_name' => $name,
                'password' => $password,
                'url' => $shopUrl,
            ],
        ];

        $response = static::executeApi($url, $params, 'POST');

        if (is_array($response)) {
            return $response;
        }

        return false;
    }

    private static function response(string $success, string $html, string $display)
    {
        return [
            'success' => $success,
            'html' => $html,
            'display' => $display,
        ];
    }

    public static function signUp(
        string $name,
        string $email,
        string $password,
        string $shopUrl,
        string $apiKey,
        string $accessToken
    ) {
        $html = '';
        $isValidEmail = static::checkEmailAvailability($email);
        $display = 'register';
        $success = false;

        if ($isValidEmail['status']['code'] != 200 || empty($isValidEmail['response']['available'])) {
            $html .= 'This email is not available. Please access to your Yotpo account to get Api and Secret token.';

            return static::response($success, $html, $display);
        }

        $response = static::checkIfB2cUser($email);

        if (empty($response['response']['data'])) {
            $registerResponse = static::register($email, $name, $password, $shopUrl);

            if ($registerResponse['status']['code'] != 200) {
                $html .= $registerResponse['status_message'];

                return static::response($success, $html, $display);
            }

            $appKey = $registerResponse['response']['app_key'];
            $secret = $registerResponse['response']['secret'];
            $accountPlatformResponse = static::createAcountPlatform($shopUrl, $apiKey, $accessToken);

            if ($accountPlatformResponse['status']['code'] != 200) {
                $html .= 'Could not create account correctly, authorization failed';

                return static::response($success, $html, $display);
            }

            Configuration::updateValue('MY_YOTPO_API_KEY', $appKey);
            Configuration::updateValue('MY_YOTPO_API_SECRET', $secret);

            $html .= 'Account successfully created';
            $success = true;
            $display = 'settings';

            return static::response($success, $html, $display);
        } else {
            $id = (int) $response['response']['data']['id'];
            $data = [
                'password' => $password,
                'display_name' => $name,
            ];

            static::createUserMigration($id, $data, $shopUrl);
            static::notifyUserMigration($id);
            $html .= 'We have sent you a confirmation email.
                Please check and click on the link to get your app key and secret token to fill out below.';

            return static::response($success, $html, $display);
        }
    }
}
