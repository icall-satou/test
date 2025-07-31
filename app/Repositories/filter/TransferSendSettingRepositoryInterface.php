<?php

namespace App\Repositories\filter;

interface TransferSendSettingRepositoryInterface
{
    /**
     * 該当顧客の転送フラグ状態をチェックする
     * 全キャリアをチェックして1つでもtransfer_flagがtrueならtrueを返す
     *
     * @param   string $client_code     顧客コード
     * @return  bool                    転送フラグの状態（true：転送機能有効、false：転送機能無効）
     */
    public function hasTransferFlag($client_code);

    /**
     * キャリア別の転送設定状態を取得する
     *
     * @param   string $client_code     顧客コード
     * @return  array                   キャリア別の転送設定状態の配列
     */
    public function getCarrierTransferSettings($client_code);

    /**
     * 指定したキャリアの転送を手動停止する
     *
     * @param   string $client_code     顧客コード
     * @param   string $carrier         キャリア
     * @return  bool                    処理結果（true：成功、false：失敗）
     */
    public function stopCarrierTransfer($client_code, $carrier);
}
