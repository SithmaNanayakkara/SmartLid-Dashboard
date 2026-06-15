<?php

namespace App\Services;

class CertChain
{
    /**
     * Dummy getCertification
     * Simulates a blockchain verification
     *
     * @param string $workerKey - keccak256 hash of employee_id
     * @return array
     */
    public function getCertification(string $workerKey)
    {
        // For testing, you can simulate different scenarios
        // Example: even workerKeys are certified, odd are not
        if (hexdec(substr($workerKey, -1)) % 2 === 0) {
            return [
                'exists' => true,
                'revoked' => false,
                'validUntil' => time() + 86400, // valid for 1 day
            ];
        } else {
            return [
                'exists' => false,
                'revoked' => true,
                'validUntil' => 0,
            ];
        }
    }
}
