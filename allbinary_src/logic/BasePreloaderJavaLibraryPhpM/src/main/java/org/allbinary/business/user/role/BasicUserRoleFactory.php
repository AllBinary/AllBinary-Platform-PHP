<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\role;

class BasicUserRoleFactory extends \java\lang\Object_ {
    public $INACTIVITYTIMEOUT = 0;
    public $CUSTOMERTIMEOUT = 0;
    public $CUSTOMERMAXSESSIONTIME = 0;
    public $MAXSESSIONTIME = 0;
    public $INSTALLER = null;
    public $ADMINISTRATOR = null;
    public $CUSTOMER = null;
    public $SUBSCRIBERCUSTOMER = null;
    public $WHOLESALECUSTOMER = null;
    public $STOREMANAGER = null;
    public $PRODUCTMANAGER = null;
    public $CUSTOMERMANAGER = null;
    public $PAYMENTMANAGER = null;
    public $ORDERMANAGER = null;
    public $WEBMANAGER = null;
    public $REVIEWER = null;
    public $SHIPPING = null;
    public $ADJUSTER = null;
    public $WORKFLOWEDITOR = null;
    public $WIZARD = null;
    public $VIEWEDITOR = null;
    public static $jci_BasicUserRoleFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BasicUserRoleFactory) {
            return;
        }
        self::$jci_BasicUserRoleFactory = true;
        self::$instance = (new \org\allbinary\business\user\role\BasicUserRoleFactory())->jinit_BasicUserRoleFactory_0();
    }

    public function initFields_BasicUserRoleFactory() {
        $this->INACTIVITYTIMEOUT = 360000000;
        $this->CUSTOMERTIMEOUT = 360000000;
        $this->CUSTOMERMAXSESSIONTIME = 360000000;
        $this->MAXSESSIONTIME = 360000000;
        $this->INSTALLER = (new \org\allbinary\business\user\role\BasicUserRole())->jinit_BasicUserRole_4('Installer', 16, $this->MAXSESSIONTIME, $this->INACTIVITYTIMEOUT);
        $this->ADMINISTRATOR = (new \org\allbinary\business\user\role\BasicUserRole())->jinit_BasicUserRole_4('Administrator', 0, $this->MAXSESSIONTIME, $this->INACTIVITYTIMEOUT);
        $this->CUSTOMER = (new \org\allbinary\business\user\role\BasicUserRole())->jinit_BasicUserRole_5('CustomerUser', 'Customer User', 1, $this->CUSTOMERTIMEOUT, $this->CUSTOMERMAXSESSIONTIME);
        $this->SUBSCRIBERCUSTOMER = (new \org\allbinary\business\user\role\BasicUserRole())->jinit_BasicUserRole_5('SubscriberUser', 'Subscriber User', 2, $this->CUSTOMERTIMEOUT, $this->CUSTOMERMAXSESSIONTIME);
        $this->WHOLESALECUSTOMER = (new \org\allbinary\business\user\role\BasicUserRole())->jinit_BasicUserRole_5('WholesaleUser', 'Wholesale User', 3, $this->CUSTOMERTIMEOUT, $this->CUSTOMERMAXSESSIONTIME);
        $this->STOREMANAGER = (new \org\allbinary\business\user\role\BasicUserRole())->jinit_BasicUserRole_5('StoreManager', 'Store Manager', 4, $this->MAXSESSIONTIME, $this->INACTIVITYTIMEOUT);
        $this->PRODUCTMANAGER = (new \org\allbinary\business\user\role\BasicUserRole())->jinit_BasicUserRole_5('ProductManager', 'Product Manager', 5, $this->MAXSESSIONTIME, $this->INACTIVITYTIMEOUT);
        $this->CUSTOMERMANAGER = (new \org\allbinary\business\user\role\BasicUserRole())->jinit_BasicUserRole_5('UserManager', 'User Manager', 6, $this->MAXSESSIONTIME, $this->INACTIVITYTIMEOUT);
        $this->PAYMENTMANAGER = (new \org\allbinary\business\user\role\BasicUserRole())->jinit_BasicUserRole_5('PaymentManager', 'Payment Manager', 7, $this->MAXSESSIONTIME, $this->INACTIVITYTIMEOUT);
        $this->ORDERMANAGER = (new \org\allbinary\business\user\role\BasicUserRole())->jinit_BasicUserRole_5('OrderManager', 'Order Manager', 8, $this->MAXSESSIONTIME, $this->INACTIVITYTIMEOUT);
        $this->WEBMANAGER = (new \org\allbinary\business\user\role\BasicUserRole())->jinit_BasicUserRole_5('WebManager', 'Web Manager', 9, $this->MAXSESSIONTIME, $this->INACTIVITYTIMEOUT);
        $this->REVIEWER = (new \org\allbinary\business\user\role\BasicUserRole())->jinit_BasicUserRole_4('Reviewer', 10, $this->MAXSESSIONTIME, $this->INACTIVITYTIMEOUT);
        $this->SHIPPING = (new \org\allbinary\business\user\role\BasicUserRole())->jinit_BasicUserRole_4('Shipping', 11, $this->MAXSESSIONTIME, $this->INACTIVITYTIMEOUT);
        $this->ADJUSTER = (new \org\allbinary\business\user\role\BasicUserRole())->jinit_BasicUserRole_4('Adjuster', 12, $this->MAXSESSIONTIME, $this->INACTIVITYTIMEOUT);
        $this->WORKFLOWEDITOR = (new \org\allbinary\business\user\role\BasicUserRole())->jinit_BasicUserRole_5('WorkFlowEditor', 'WorkFlow Editor', 13, $this->MAXSESSIONTIME, $this->INACTIVITYTIMEOUT);
        $this->WIZARD = (new \org\allbinary\business\user\role\BasicUserRole())->jinit_BasicUserRole_5('WizardUser', 'Wizard User', 14, $this->MAXSESSIONTIME, $this->INACTIVITYTIMEOUT);
        $this->VIEWEDITOR = (new \org\allbinary\business\user\role\BasicUserRole())->jinit_BasicUserRole_5('ViewEditor', 'View Editor', 15, $this->MAXSESSIONTIME, $this->INACTIVITYTIMEOUT);
        return $this;
    }

    public function jinit_BasicUserRoleFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicUserRoleFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\business\user\role\BasicUserRoleFactory::jclinit();

