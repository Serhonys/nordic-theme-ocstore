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

        // Скопируйте остальную логику из grand.php и замените grand на nordic
        $data['heading_title'] = $this->language->get('heading_title');
        // ... далее по аналогии с Grand
    }

    protected function validate() {
        if (!$this->user->hasPermission('modify', 'extension/theme/nordic')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }
        return !$this->error;
    }
}
