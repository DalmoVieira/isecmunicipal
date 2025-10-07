<?php
class PedidoModel {
    private $db;
    private $table = 'pedidos';
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    public function criar($dados) {
        try {
            // Gerar protocolo único com prefixo ESIC
            $protocolo = 'ESIC-' . date('Ymd') . '-' . substr(uniqid(), -4);
            
            // Calcular prazo de resposta (20 dias a partir da data atual)
            $prazo_resposta = date('Y-m-d', strtotime('+20 days'));
            
            $query = "INSERT INTO " . $this->table . " 
                    (protocolo, titulo, descricao, solicitante_id, 
                     prazo_resposta, status, data_criacao)
                    VALUES 
                    (:protocolo, :titulo, :descricao, :solicitante_id, 
                     :prazo_resposta, 'pendente', NOW())";
            
            $stmt = $this->db->prepare($query);
            
            $stmt->bindParam(':protocolo', $protocolo);
            $stmt->bindParam(':titulo', $dados['titulo']);
            $stmt->bindParam(':descricao', $dados['descricao']);
            $stmt->bindParam(':solicitante_id', $_SESSION['user_id'] ?? null);
            $stmt->bindParam(':prazo_resposta', $prazo_resposta);
            
            if ($stmt->execute()) {
                return $protocolo;
            }
            
            return false;
            
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        }
    }

   /**
 * Buscar pedido por número de protocolo
 * @param string $protocolo Número do protocolo (ex: ESIC-20231201-0001)
 * @return array|false Retorna os dados do pedido ou false se não encontrado
 */
public function buscarPorProtocolo($protocolo) {
    // Limpar e validar o protocolo
    $protocolo = trim($protocolo);
    $protocolo = strtoupper($protocolo);
    
    $query = "SELECT * FROM {$this->table} WHERE protocolo = :protocolo";
    $stmt = $this->db->prepare($query);
    $stmt->bindParam(":protocolo", $protocolo);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $pedido = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Calcular dias restantes para o prazo
        $data_prazo = new DateTime($pedido['prazo_resposta']);
        $data_atual = new DateTime();
        $dias_restantes = $data_atual->diff($data_prazo)->days;
        $dias_restantes = $data_prazo > $data_atual ? $dias_restantes : -$dias_restantes;
        
        $pedido['dias_restantes'] = $dias_restantes;
        $pedido['prazo_status'] = $this->calcularStatusPrazo($dias_restantes, $pedido['status']);
        
        return $pedido;
    }
    
    return false;
}

/**
 * Calcular status do prazo baseado nos dias restantes
 * @param int $dias_restantes Número de dias restantes (negativo se atrasado)
 * @param string $status Status atual do pedido
 * @return string Status do prazo
 */
private function calcularStatusPrazo($dias_restantes, $status) {
    if ($status !== 'pendente') {
        return 'concluido';
    }
    
    if ($dias_restantes < 0) {
        return 'atrasado';
    } elseif ($dias_restantes <= 3) {
        return 'urgente';
    } elseif ($dias_restantes <= 7) {
        return 'proximo';
    } else {
        return 'normal';
    }
}

/**
 * Buscar múltiplos pedidos por email do requerente
 * @param string $email Email do requerente
 * @return array Lista de pedidos do requerente
 */
public function buscarPorEmail($email) {
    $query = "SELECT p.* FROM {$this->table} p 
              INNER JOIN usuarios u ON p.solicitante_id = u.id 
              WHERE u.email = :email 
              ORDER BY p.data_criacao DESC";
    $stmt = $this->db->prepare($query);
    $stmt->bindParam(":email", $email);
    $stmt->execute();
    
    $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Calcular status do prazo para cada pedido
    foreach ($pedidos as &$pedido) {
        $data_prazo = new DateTime($pedido['prazo_resposta']);
        $data_atual = new DateTime();
        $dias_restantes = $data_atual->diff($data_prazo)->days;
        $dias_restantes = $data_prazo > $data_atual ? $dias_restantes : -$dias_restantes;
        
        $pedido['dias_restantes'] = $dias_restantes;
        $pedido['prazo_status'] = $this->calcularStatusPrazo($dias_restantes, $pedido['status']);
        }
    
        return $pedidos;
    }

}
?>