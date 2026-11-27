<?php
class ControllerExtensionThemeNordic extends Controller {
    private $error = array();

    public function index() {
        $this->load->language('extension/theme/nordic');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('setting/setting');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
            $this->model_setting_setting->editSetting('theme_nordic', $this->request->post, $this->request->get['store_id']);

            $this->session->data['success'] = $this->language->get('text_success');

            $this->response->redirect($this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=theme', true));
        }

        if (isset($this->error['warning'])) {
            $data['error_warning'] = $this->error['warning'];
        } else {
            $data['error_warning'] = '';
        }

        $data['breadcrumbs'] = array();

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
        );

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('text_extension'),
            'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=theme', true)
        );

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link('extension/theme/nordic', 'user_token=' . $this->session->data['user_token'] . '&store_id=' . $this->request->get['store_id'], true)
        );

        $data['action'] = $this->url->link('extension/theme/nordic', 'user_token=' . $this->session->data['user_token'] . '&store_id=' . $this->request->get['store_id'], true);

        $data['cancel'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=theme', true);

        if (isset($this->request->get['store_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
            $setting_info = $this->model_setting_setting->getSetting('theme_nordic', $this->request->get['store_id']);
        }

        if (isset($this->request->post['theme_nordic_directory'])) {
            $data['theme_nordic_directory'] = $this->request->post['theme_nordic_directory'];
        } elseif (isset($setting_info['theme_nordic_directory'])) {
            $data['theme_nordic_directory'] = $setting_info['theme_nordic_directory'];
        } else {
            $data['theme_nordic_directory'] = 'nordic';
        }

        $data['directories'] = array();

        $directories = glob(DIR_CATALOG . 'view/theme/*', GLOB_ONLYDIR);

        foreach ($directories as $directory) {
            $data['directories'][] = basename($directory);
        }

        if (isset($this->request->post['theme_nordic_status'])) {
            $data['theme_nordic_status'] = $this->request->post['theme_nordic_status'];
        } elseif (isset($setting_info['theme_nordic_status'])) {
            $data['theme_nordic_status'] = $setting_info['theme_nordic_status'];
        } else {
            $data['theme_nordic_status'] = '';
        }

        $fields = ['phone', 'schedule', 'promo', 'city', 'header_phone'];

        foreach ($fields as $field) {
            $key = 'theme_nordic_' . $field;
            if (isset($this->request->post[$key])) {
                $data[$key] = $this->request->post[$key];
            } elseif (isset($setting_info[$key])) {
                $data[$key] = $setting_info[$key];
            } else {
                $data[$key] = '';
            }
        }

        $image_fields = ['product_limit', 'product_description_length'];

        foreach ($image_fields as $field) {
            $key = 'theme_nordic_' . $field;
            if (isset($this->request->post[$key])) {
                $data[$key] = $this->request->post[$key];
            } elseif (isset($setting_info[$key])) {
                $data[$key] = $setting_info[$key];
            } else {
                $data[$key] = '';
            }
        }

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/theme/nordic', $data));
    }

    protected function validate() {
        if (!$this->user->hasPermission('modify', 'extension/theme/nordic')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }

        if (empty($this->request->post['theme_nordic_product_limit'])) {
            $this->error['product_limit'] = $this->language->get('error_limit');
        }

        if (empty($this->request->post['theme_nordic_product_description_length'])) {
            $this->error['product_description_length'] = $this->language->get('error_limit');
        }

        return !$this->error;
    }
}
