<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\context\modules\storefront;

class StoreFrontsData extends \java\lang\Object_ {
    public $TYPE = null;
    public $RETAIL = null;
    public $SUBSCRIPTION = null;
    public $AUCTION = null;
    public $NEWS = null;
    public $BLOG = null;
    public $FORUM = null;
    public static $jci_StoreFrontsData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_StoreFrontsData) {
            return;
        }
        self::$jci_StoreFrontsData = true;
        self::$instance = (new \org\allbinary\business\context\modules\storefront\StoreFrontsData())->jinit_StoreFrontsData_0();
    }

    public function initFields_StoreFrontsData() {
        $this->TYPE = 'STOREFRONTS_TYPE';
        $this->RETAIL = 'STOREFRONTS_RETAIL';
        $this->SUBSCRIPTION = 'STOREFRONTS_SUBSCRIPTION';
        $this->AUCTION = 'STOREFRONTS_AUCTION';
        $this->NEWS = 'STOREFRONTS_NEWS';
        $this->BLOG = 'STOREFRONTS_BLOG';
        $this->FORUM = 'STOREFRONTS_FORUM';
        return $this;
    }

    public function jinit_StoreFrontsData_0() {
        $this->jinit_Object_0();
        $this->initFields_StoreFrontsData();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\business\context\modules\storefront\StoreFrontsData::jclinit();

