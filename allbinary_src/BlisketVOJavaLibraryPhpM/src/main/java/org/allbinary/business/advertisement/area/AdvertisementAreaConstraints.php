<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\advertisement\area;

class AdvertisementAreaConstraints extends \java\lang\Object_ implements \org\allbinary\business\advertisement\area\AdvertisementAreaConstraintsInterface {
    public $displayInBrowserContraintsInterface = null;
    public $twoDimensionConstraintsInterface = null;
    public static $jci_AdvertisementAreaConstraints = false;

    public static function jclinit() {
        if (self::$jci_AdvertisementAreaConstraints) {
            return;
        }
        self::$jci_AdvertisementAreaConstraints = true;
    }

    public function initFields_AdvertisementAreaConstraints() {
        return $this;
    }
    public function jinit_AdvertisementAreaConstraints_1($document) {
        $this->jinit_Object_0();
        $this->initFields_AdvertisementAreaConstraints();
        $node = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\business\advertisement\area\AdvertisementAreaData::getInstance_0()->NAME, $document->getChildNodes_0());
        $this->displayInBrowserContraintsInterface = (new \org\allbinary\logic\control\contraints\display\browser\DisplayInBrowserContraints())->jinit_DisplayInBrowserContraints_1($node);
        $this->twoDimensionConstraintsInterface = (new \org\allbinary\logic\control\contraints\size\TwoDimensionalConstraint())->jinit_TwoDimensionalConstraint_1($node);
        return $this;
    }
    public function setDisplayInBrowserContraints_1($displayInBrowserContraintsInterface) {
        $this->displayInBrowserContraintsInterface = $displayInBrowserContraintsInterface;
    }
    public function getTwoDimensionContraints_1($twoDimensionConstraintsInterface) {
        $this->twoDimensionConstraintsInterface = $twoDimensionConstraintsInterface;
    }
    public function getDisplayInBrowserContraints_0() {
        return $this->displayInBrowserContraintsInterface;
    }
    public function getTwoDimensionContraints_0() {
        return $this->twoDimensionConstraintsInterface;
    }
}

\org\allbinary\business\advertisement\area\AdvertisementAreaConstraints::jclinit();

