<?php
class PedidoController {
    private $db;
    private $model;
    
    public function __construct($db) {
        $this->db = $db;
        $this->model = new PedidoModel($db);
    }
    
    public function processarNovoPedido($dados) {
        // Validar dados
        if (empty($dados['titulo']) || empty($dados['descricao'])) {
            return [
                'success' => false,
                'message' => 'Por favor, preencha todos os campos obrigatórios.'
            ];
        }
        
        // Processar o pedido
        $protocolo = $this->model->criar($dados);
        
        if ($protocolo) {
            return [
                'success' => true,
                'message' => 'Pedido criado com sucesso!',
                'protocolo' => $protocolo
            ];
        }
        
        return [
            'success' => false,
            'message' => 'Erro ao criar pedido. Tente novamente.'
        ];
    }
}
?>