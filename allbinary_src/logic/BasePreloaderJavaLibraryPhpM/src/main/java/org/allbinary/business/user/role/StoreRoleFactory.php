<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\role;

class StoreRoleFactory extends \java\lang\Object_ {
    public $roles = null;
    public $subscriberRoles = null;
    public $wholesaleRoles = null;
    public static $jci_StoreRoleFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_StoreRoleFactory) {
            return;
        }
        self::$jci_StoreRoleFactory = true;
        self::$instance = (new \org\allbinary\business\user\role\StoreRoleFactory())->jinit_StoreRoleFactory_0();
    }

    public function initFields_StoreRoleFactory() {
        $this->roles = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->subscriberRoles = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->wholesaleRoles = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_StoreRoleFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_StoreRoleFactory();
        $basicUserRoleFactory = \org\allbinary\business\user\role\BasicUserRoleFactory::getInstance_0();
        $this->roles->add_1($basicUserRoleFactory->CUSTOMER);
        $this->roles->add_1($basicUserRoleFactory->SUBSCRIBERCUSTOMER);
        $this->roles->add_1($basicUserRoleFactory->WHOLESALECUSTOMER);
        $this->subscriberRoles->add_1($basicUserRoleFactory->SUBSCRIBERCUSTOMER);
        $this->wholesaleRoles->add_1($basicUserRoleFactory->WHOLESALECUSTOMER);
        return $this;
    }
    public function getRoles_0() {
        return $this->roles;
    }
    public function getSubscriberRoles_0() {
        return $this->subscriberRoles;
    }
    public function getWholesaleRoles_0() {
        return $this->wholesaleRoles;
    }
}

\org\allbinary\business\user\role\StoreRoleFactory::jclinit();

