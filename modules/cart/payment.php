<?php
class PaymentSystem {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    public function processPayment($order_id, $payment_method, $payment_data) {
        switch($payment_method) {
            case 'card':
                return $this->processCardPayment($order_id, $payment_data);
            case 'paypal':
                return $this->processPaypalPayment($order_id, $payment_data);
            case 'on_delivery':
                return $this->processOnDelivery($order_id);
            default:
                throw new Exception('Méthode de paiement non supportée');
        }
    }
    
    private function processCardPayment($order_id, $payment_data) {
        // Intégration Stripe ou autre processeur
        try {
            // Simulation paiement carte
            $transaction_id = 'tx_' . uniqid();
            
            $this->updateOrderPayment($order_id, [
                'status' => 'paid',
                'transaction_id' => $transaction_id,
                'paid_at' => date('Y-m-d H:i:s')
            ]);
            
            return ['success' => true, 'transaction_id' => $transaction_id];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    private function processOnDelivery($order_id) {
        // Paiement à la livraison
        $this->updateOrderPayment($order_id, [
            'status' => 'pending_payment',
            'payment_method' => 'on_delivery'
        ]);
        
        return ['success' => true, 'message' => 'Paiement à la livraison confirmé'];
    }
    
    public function getPaymentMethods() {
        return [
            'card' => [
                'name' => 'Carte Bancaire',
                'icon' => 'fa-credit-card',
                'available' => true
            ],
            'paypal' => [
                'name' => 'PayPal',
                'icon' => 'fa-paypal',
                'available' => true
            ],
            'on_delivery' => [
                'name' => 'Paiement à la Livraison',
                'icon' => 'fa-truck',
                'available' => true,
                'extra_fee' => 2.00 // Frais supplémentaires
            ]
        ];
    }
}
?>
