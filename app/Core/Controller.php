<?php
class Controller {
    public function model($model) {
        require_once '../app/Models/' . $model . '.php';
        return new $model();
    }

    public function view($view, $data = []) {
        // Fetch Vite Assets
        $manifestPath = __DIR__ . '/../../public/dist/.vite/manifest.json';
        $vite_css = ''; $vite_js = '';
        if (file_exists($manifestPath)) {
            $manifest = json_decode(file_get_contents($manifestPath), true);
            $vite_css = isset($manifest['src/main.js']['css'][0]) ? '/Purple Panda/public/dist/' . $manifest['src/main.js']['css'][0] : '';
            $vite_js = isset($manifest['src/main.js']['file']) ? '/Purple Panda/public/dist/' . $manifest['src/main.js']['file'] : '';
        }
        $data['vite_css'] = $vite_css;
        $data['vite_js'] = $vite_js;

        if (file_exists('../app/Views/' . $view . '.php')) {
            require_once '../app/Views/' . $view . '.php';
        } else {
            die("View does not exist.");
        }
    }
}
