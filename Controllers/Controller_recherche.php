<?php

class Controller_recherche extends Controller{
    public function action_index() {
        $model = Model::getModel();
        $specialites = $model->getSpecialites();     
        $approches   = $model->getTypesApproche();   

        $data = [
            'modalite'    => $_POST['modalite']    ?? $_GET['modalite']    ?? 'cabinet',
            'specialite'  => $_POST['specialite']  ?? $_GET['specialite']  ?? '',
            'approche'    => $_POST['approche']    ?? $_GET['approche']    ?? '',
            'specialites' => $specialites,
            'approches'   => $approches
        ];
        $this->render("recherche_praticiens", $data);
    }
    public function action_recherche() {
        $model = Model::getModel();

        $modalite   = $_POST['modalite']   ?? $_GET['modalite']   ?? 'cabinet';
        $specialite = $_POST['specialite'] ?? $_GET['specialite'] ?? [];
        $approche   = $_POST['approche']   ?? $_GET['approche']   ?? '';
        $ville_cp   = $_POST['ville_cp']   ?? $_GET['ville_cp']   ?? '';
        $order      = $_GET['order'] ?? ''; 
        $resultats = $model->rechercherPraticiensSimple([
            'modalite'   => $modalite,
            'specialite' => $specialite,
            'approche'   => $approche,
            'ville_cp'   => $ville_cp,
            'order'      => $order
        ]);

    // Extraire leurs IDs
    $ids_praticiens = array_column($resultats, 'id_praticien');

    // Récupérer les spécialités de tous ces praticiens
    $specialites_map = $model->getSpecialitesByPraticiens($ids_praticiens);

    // Ajouter les spécialités dans chaque praticien
    foreach ($resultats as &$p) {
        $id = $p['id_praticien'];
        $p['specialites'] = $specialites_map[$id] ?? [];
    }
    
        $data = [
            'modalite'   => $modalite, 'specialite' => $specialite, 'approche'   => $approche, 'ville_cp'   => $ville_cp, 'order'      => $order, 'resultats'  => $resultats
        ];

        $this->render("resultats_praticiens", $data);
    }
    public function action_default() {
        $this->action_index();
    }
}
