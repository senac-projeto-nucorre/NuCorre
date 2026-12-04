-- NuCorre: extensao administrativa. Execute no banco existente, sem reimportar database.sql.
USE nu_corre;
CREATE TABLE IF NOT EXISTS crm_cliente (
    fk_cod_usuario INT PRIMARY KEY,
    cidade VARCHAR(100) NULL,
    vip TINYINT(1) NOT NULL DEFAULT 0,
    CONSTRAINT fk_crm_cliente_usuario FOREIGN KEY (fk_cod_usuario) REFERENCES usuario(cod_usuario) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT ck_crm_cliente_vip CHECK (vip IN (0,1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS crm_historico (
    cod_historico INT AUTO_INCREMENT PRIMARY KEY,
    fk_cod_cliente INT NOT NULL,
    fk_cod_admin INT NOT NULL,
    mensagem VARCHAR(1000) NOT NULL,
    data_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_crm_cliente_data (fk_cod_cliente, data_registro),
    CONSTRAINT fk_crm_hist_cliente FOREIGN KEY (fk_cod_cliente) REFERENCES usuario(cod_usuario) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_crm_hist_admin FOREIGN KEY (fk_cod_admin) REFERENCES usuario(cod_usuario) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
