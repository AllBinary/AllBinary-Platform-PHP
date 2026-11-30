<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\context\modules\storefront;

class StoreFrontData extends \java\lang\Object_ {
    public $CANCEL = null;
    public $SELECT = null;
    public $INSTALL = null;
    public $INSTALL_COMPLETE = null;
    public $NAME = null;
    public $CURRENTHOSTNAME = null;
    public $CURRENTHOSTNAMEPATH = null;
    public $CURRENTHOMEHOSTNAME = null;
    public $CURRENTHOMEHOSTNAMEPATH = null;
    public $HOMEHOSTNAME = null;
    public $HOMEHOSTNAMEPATH = null;
    public $HOSTNAME = null;
    public $HOSTNAMEPATH = null;
    public $TESTHOMEHOSTNAME = null;
    public $TESTHOMEHOSTNAMEPATH = null;
    public $TESTHOSTNAME = null;
    public $TESTHOSTNAMEPATH = null;
    public $IMAGEPATH = null;
    public $STATICPATH = null;
    public $CATEGORYPATH = null;
    public $INVENTORYCONTROL = null;
    public $CONFIGURATION = null;
    public $SUBSTORES = null;
    public $TAGLOCATION = null;
    public $PACKAGELOCATION = null;
    public $FTP = null;
    public $FTPPATH = null;
    public $FTPUSERNAME = null;
    public $FTPPASSWORD = null;
    public $TESTFTP = null;
    public $TESTFTPPATH = null;
    public $TESTFTPUSERNAME = null;
    public $TESTFTPPASSWORD = null;
    public $SELECTSTORENAME = null;
    public static $jci_StoreFrontData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_StoreFrontData) {
            return;
        }
        self::$jci_StoreFrontData = true;
        self::$instance = (new \org\allbinary\business\context\modules\storefront\StoreFrontData())->jinit_StoreFrontData_0();
    }

    public function initFields_StoreFrontData() {
        $this->CANCEL = 'Cancel Store Front';
        $this->SELECT = 'Select Store Front';
        $this->INSTALL = 'Install Store Front';
        $this->INSTALL_COMPLETE = 'Install Store Front Complete';
        $this->NAME = 'STOREFRONT_NAME';
        $this->CURRENTHOSTNAME = 'STOREFRONT_CURRENTHOSTNAME';
        $this->CURRENTHOSTNAMEPATH = 'STOREFRONT_CURRENTHOSTNAMEPATH';
        $this->CURRENTHOMEHOSTNAME = 'STOREFRONT_CURRENTHOMEHOSTNAME';
        $this->CURRENTHOMEHOSTNAMEPATH = 'STOREFRONT_CURRENTHOMEHOSTNAMEPATH';
        $this->HOMEHOSTNAME = 'STOREFRONT_HOMEHOSTNAME';
        $this->HOMEHOSTNAMEPATH = 'STOREFRONT_HOMEHOSTNAMEPATH';
        $this->HOSTNAME = 'STOREFRONT_HOSTNAME';
        $this->HOSTNAMEPATH = 'STOREFRONT_HOSTNAMEPATH';
        $this->TESTHOMEHOSTNAME = 'STOREFRONT_TESTHOMEHOSTNAME';
        $this->TESTHOMEHOSTNAMEPATH = 'STOREFRONT_TESTHOMEHOSTNAMEPATH';
        $this->TESTHOSTNAME = 'STOREFRONT_TESTHOSTNAME';
        $this->TESTHOSTNAMEPATH = 'STOREFRONT_TESTHOSTNAMEPATH';
        $this->IMAGEPATH = 'STOREFRONT_IMAGEPATH';
        $this->STATICPATH = 'STOREFRONT_STATICPATH';
        $this->CATEGORYPATH = 'STOREFRONT_CATEGORYPATH';
        $this->INVENTORYCONTROL = 'STOREFRONT_INVENTORYCONTROL';
        $this->CONFIGURATION = 'STOREFRONT_CONFIGURATION';
        $this->SUBSTORES = 'STOREFRONT_SUBSTORES';
        $this->TAGLOCATION = 'STOREFRONT_TAGLOCATION';
        $this->PACKAGELOCATION = 'STOREFRONT_PACKAGELOCATION';
        $this->FTP = 'STOREFRONT_FTP';
        $this->FTPPATH = 'STOREFRONT_FTPPATH';
        $this->FTPUSERNAME = 'STOREFRONT_FTPUSERNAME';
        $this->FTPPASSWORD = 'STOREFRONT_FTPPASSWORD';
        $this->TESTFTP = 'STOREFRONT_TESTFTP';
        $this->TESTFTPPATH = 'STOREFRONT_TESTFTPPATH';
        $this->TESTFTPUSERNAME = 'STOREFRONT_TESTFTPUSERNAME';
        $this->TESTFTPPASSWORD = 'STOREFRONT_TESTFTPPASSWORD';
        $this->SELECTSTORENAME = 'STOREFRONT_SELECTSTORENAME';
        return $this;
    }

    public function jinit_StoreFrontData_0() {
        $this->jinit_Object_0();
        $this->initFields_StoreFrontData();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\business\context\modules\storefront\StoreFrontData::jclinit();

