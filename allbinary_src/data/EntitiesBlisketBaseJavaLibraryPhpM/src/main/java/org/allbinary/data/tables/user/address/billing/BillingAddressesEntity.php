<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user\address\billing;

class BillingAddressesEntity extends \org\allbinary\data\tables\user\address\StreetAddressesEntity {
    public $TABLENAME = null;
    public static $jci_BillingAddressesEntity = false;

    public static function jclinit() {
        if (self::$jci_BillingAddressesEntity) {
            return;
        }
        self::$jci_BillingAddressesEntity = true;
    }

    public function initFields_BillingAddressesEntity() {
        $this->TABLENAME = 'billing';
        return $this;
    }
    public function jinit_BillingAddressesEntity_1($userName) {
        $this->jinit_StreetAddressesEntity_1($userName);
        $this->initFields_BillingAddressesEntity();
        $this->setTableName_1($this->TABLENAME);
        return $this;
    }
}

\org\allbinary\data\tables\user\address\billing\BillingAddressesEntity::jclinit();

