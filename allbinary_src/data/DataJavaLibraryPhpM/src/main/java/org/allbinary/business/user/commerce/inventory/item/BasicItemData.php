<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\inventory\item;

class BasicItemData extends \java\lang\Object_ {
    public $ITEM = null;
    public $TOTAL = null;
    public $ID = null;
    public $NUMBER = null;
    public $INBASKETS = null;
    public $WEIGHT = null;
    public $NEWORUSED = null;
    public $SUMMARY = null;
    public $DISTRIBUTOR = null;
    public $IDUSEDBYDISTRIBUTOR = null;
    public $PRODUCEDBY = null;
    public $PRODUCTIONDATE = null;
    public $STARTPRODUCTIONDATE = null;
    public $DESCRIPTION = null;
    public $KEYWORDS = null;
    public $CATEGORY = null;
    public $TYPE = null;
    public $IMAGE = null;
    public $SMALLIMAGE = null;
    public $MEDIUMIMAGE = null;
    public $LARGEIMAGE = null;
    public $PRICE = null;
    public $COMMENT = null;
    public $CUSTOMS = null;
    public $DOWNLOADS = null;
    public $GROUPS = null;
    public $OPTIONS = null;
    public $PERMISSIONS = null;
    public $SPECIALS = null;
    public static $jci_BasicItemData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BasicItemData) {
            return;
        }
        self::$jci_BasicItemData = true;
        self::$instance = (new \org\allbinary\business\user\commerce\inventory\item\BasicItemData())->jinit_BasicItemData_0();
    }

    public function initFields_BasicItemData() {
        $this->ITEM = 'BASICITEM';
        $this->TOTAL = 'BASICITEM_TOTAL';
        $this->ID = 'BASICITEM_ID';
        $this->NUMBER = 'BASICITEM_NUMBER';
        $this->INBASKETS = 'BASICITEM_IN_BASKETS';
        $this->WEIGHT = 'BASICITEM_WEIGHT';
        $this->NEWORUSED = 'BASICITEM_NEW_OR_USED';
        $this->SUMMARY = 'BASICITEM_SUMMARY';
        $this->DISTRIBUTOR = 'BASICITEM_DISTRIBUTOR';
        $this->IDUSEDBYDISTRIBUTOR = 'BASICITEM_IDUSEDBYDISTRIBUTOR';
        $this->PRODUCEDBY = 'BASICITEM_PRODUCEDBY';
        $this->PRODUCTIONDATE = 'BASICITEM_PRODUCTIONDATE';
        $this->STARTPRODUCTIONDATE = 'BASICITEM_STARTPRODUCTIONDATE';
        $this->DESCRIPTION = 'BASICITEM_DESCRIPTION';
        $this->KEYWORDS = 'BASICITEM_KEYWORDS';
        $this->CATEGORY = 'BASICITEM_CATEGORY';
        $this->TYPE = 'BASICITEM_TYPE';
        $this->IMAGE = 'BASICITEM_IMG';
        $this->SMALLIMAGE = 'BASICITEM_SMALL_IMG';
        $this->MEDIUMIMAGE = 'BASICITEM_MEDIUM_IMG';
        $this->LARGEIMAGE = 'BASICITEM_LARGE_IMG';
        $this->PRICE = 'BASICITEM_PRICE';
        $this->COMMENT = 'BASICITEM_COMMENT';
        $this->CUSTOMS = 'BASICITEM_CUSTOMS';
        $this->DOWNLOADS = 'BASICITEM_DOWNLOADS';
        $this->GROUPS = 'BASICITEM_GROUPS';
        $this->OPTIONS = 'BASICITEM_OPTIONS';
        $this->PERMISSIONS = 'BASICITEM_PERMISSIONS';
        $this->SPECIALS = 'BASICITEM_SPECIALS';
        return $this;
    }

    public function jinit_BasicItemData_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicItemData();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\business\user\commerce\inventory\item\BasicItemData::jclinit();

