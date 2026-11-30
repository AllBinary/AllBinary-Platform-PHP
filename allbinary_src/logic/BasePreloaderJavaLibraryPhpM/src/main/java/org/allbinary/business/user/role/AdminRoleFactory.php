<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\role;

class AdminRoleFactory extends \java\lang\Object_ {
    public $adminRoles = null;
    public $storeAdminRoles = null;
    public $storeManagementRoles = null;
    public $productManagementRoles = null;
    public $reviewManagementRoles = null;
    public $customerManagementRoles = null;
    public $workflowManagementRoles = null;
    public $orderManagementRoles = null;
    public $adjusterManagementRoles = null;
    public $shippingManagementRoles = null;
    public $webManagementRoles = null;
    public static $jci_AdminRoleFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AdminRoleFactory) {
            return;
        }
        self::$jci_AdminRoleFactory = true;
        self::$instance = (new \org\allbinary\business\user\role\AdminRoleFactory())->jinit_AdminRoleFactory_0();
    }

    public function initFields_AdminRoleFactory() {
        $this->adminRoles = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->storeAdminRoles = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->storeManagementRoles = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->productManagementRoles = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->reviewManagementRoles = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->customerManagementRoles = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->workflowManagementRoles = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->orderManagementRoles = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->adjusterManagementRoles = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->shippingManagementRoles = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->webManagementRoles = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_AdminRoleFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AdminRoleFactory();
        $basicUserRoleFactory = \org\allbinary\business\user\role\BasicUserRoleFactory::getInstance_0();
        $this->adminRoles->add_1($basicUserRoleFactory->ADMINISTRATOR);
        $this->storeAdminRoles->add_1($basicUserRoleFactory->ADMINISTRATOR);
        $this->storeAdminRoles->add_1($basicUserRoleFactory->STOREMANAGER);
        $this->storeManagementRoles->add_1($basicUserRoleFactory->ADMINISTRATOR);
        $this->storeManagementRoles->add_1($basicUserRoleFactory->STOREMANAGER);
        $this->storeManagementRoles->add_1($basicUserRoleFactory->CUSTOMERMANAGER);
        $this->storeManagementRoles->add_1($basicUserRoleFactory->ADJUSTER);
        $this->storeManagementRoles->add_1($basicUserRoleFactory->PRODUCTMANAGER);
        $this->storeManagementRoles->add_1($basicUserRoleFactory->REVIEWER);
        $this->storeManagementRoles->add_1($basicUserRoleFactory->SHIPPING);
        $this->productManagementRoles->add_1($basicUserRoleFactory->ADMINISTRATOR);
        $this->productManagementRoles->add_1($basicUserRoleFactory->STOREMANAGER);
        $this->productManagementRoles->add_1($basicUserRoleFactory->PRODUCTMANAGER);
        $this->reviewManagementRoles->add_1($basicUserRoleFactory->ADMINISTRATOR);
        $this->reviewManagementRoles->add_1($basicUserRoleFactory->STOREMANAGER);
        $this->reviewManagementRoles->add_1($basicUserRoleFactory->REVIEWER);
        $this->customerManagementRoles->add_1($basicUserRoleFactory->ADMINISTRATOR);
        $this->customerManagementRoles->add_1($basicUserRoleFactory->STOREMANAGER);
        $this->customerManagementRoles->add_1($basicUserRoleFactory->CUSTOMERMANAGER);
        $this->workflowManagementRoles->add_1($basicUserRoleFactory->ADMINISTRATOR);
        $this->workflowManagementRoles->add_1($basicUserRoleFactory->STOREMANAGER);
        $this->workflowManagementRoles->add_1($basicUserRoleFactory->WORKFLOWEDITOR);
        $this->orderManagementRoles->add_1($basicUserRoleFactory->ADMINISTRATOR);
        $this->orderManagementRoles->add_1($basicUserRoleFactory->STOREMANAGER);
        $this->adjusterManagementRoles->add_1($basicUserRoleFactory->ADMINISTRATOR);
        $this->adjusterManagementRoles->add_1($basicUserRoleFactory->STOREMANAGER);
        $this->adjusterManagementRoles->add_1($basicUserRoleFactory->ADJUSTER);
        $this->shippingManagementRoles->add_1($basicUserRoleFactory->ADMINISTRATOR);
        $this->shippingManagementRoles->add_1($basicUserRoleFactory->STOREMANAGER);
        $this->shippingManagementRoles->add_1($basicUserRoleFactory->SHIPPING);
        $this->webManagementRoles->add_1($basicUserRoleFactory->ADMINISTRATOR);
        $this->webManagementRoles->add_1($basicUserRoleFactory->STOREMANAGER);
        $this->webManagementRoles->add_1($basicUserRoleFactory->WEBMANAGER);
        $this->webManagementRoles->add_1($basicUserRoleFactory->WORKFLOWEDITOR);
        $this->webManagementRoles->add_1($basicUserRoleFactory->VIEWEDITOR);
        return $this;
    }
    public function getProductManagementRoles_0() {
        return $this->productManagementRoles;
    }
    public function getAdminRoles_0() {
        return $this->adminRoles;
    }
    public function getStoreAdminRoles_0() {
        return $this->storeAdminRoles;
    }
    public function getStoreManagementRoles_0() {
        return $this->storeManagementRoles;
    }
    public function getReviewManagementRoles_0() {
        return $this->reviewManagementRoles;
    }
    public function getCustomerManagementRoles_0() {
        return $this->customerManagementRoles;
    }
    public function getWorkflowManagementRoles_0() {
        return $this->workflowManagementRoles;
    }
    public function getWebManagementRoles_0() {
        return $this->webManagementRoles;
    }
    public function getShippingManagementRoles_0() {
        return $this->shippingManagementRoles;
    }
    public function getAdjusterManagementRoles_0() {
        return $this->adjusterManagementRoles;
    }
    public function getOrderManagementRoles_0() {
        return $this->orderManagementRoles;
    }
}

\org\allbinary\business\user\role\AdminRoleFactory::jclinit();

