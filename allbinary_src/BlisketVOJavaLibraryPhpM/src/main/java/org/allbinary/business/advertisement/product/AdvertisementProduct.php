<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\advertisement\product;

class AdvertisementProduct extends \java\lang\Object_ implements \org\allbinary\business\advertisement\product\AdvertisementProductInterface {
    public $type = null;
    public $link = null;
    public $number = 0;
    public $constraint = null;
    public static $jci_AdvertisementProduct = false;

    public static function jclinit() {
        if (self::$jci_AdvertisementProduct) {
            return;
        }
        self::$jci_AdvertisementProduct = true;
    }

    public function initFields_AdvertisementProduct() {
        return $this;
    }
    public function jinit_AdvertisementProduct_0() {
        $this->jinit_Object_0();
        $this->initFields_AdvertisementProduct();
        return $this;
    }
    public function getType_0() {
        return $this->type;
    }
    public function getLink_0() {
        return $this->link;
    }
    public function getNumber_0() {
        return $this->number;
    }
    public function getTwoDimensionalConstraint_0() {
        return $this->constraint;
    }
}

\org\allbinary\business\advertisement\product\AdvertisementProduct::jclinit();

