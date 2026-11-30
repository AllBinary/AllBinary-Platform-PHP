<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\advertisement\search\website;

class BasicAdvertisementWebsite extends \java\lang\Object_ implements \org\allbinary\business\advertisement\search\website\AdvertisementWebsiteInterface {
    public $websiteId = null;
    public static $jci_BasicAdvertisementWebsite = false;

    public static function jclinit() {
        if (self::$jci_BasicAdvertisementWebsite) {
            return;
        }
        self::$jci_BasicAdvertisementWebsite = true;
    }

    public function initFields_BasicAdvertisementWebsite() {
        return $this;
    }
    public function jinit_BasicAdvertisementWebsite_1($websiteId) {
        $this->jinit_Object_0();
        $this->initFields_BasicAdvertisementWebsite();
        $this->websiteId = $websiteId;
        return $this;
    }
    public function toString_0() {
        return $this->websiteId;
    }
}

\org\allbinary\business\advertisement\search\website\BasicAdvertisementWebsite::jclinit();

