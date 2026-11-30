<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\generic\constraints;

class NoImageComparatorConstraints extends \org\allbinary\input\automation\module\ImageComparatorConstraints {
    public static $jci_NoImageComparatorConstraints = false;

    public static function jclinit() {
        if (self::$jci_NoImageComparatorConstraints) {
            return;
        }
        self::$jci_NoImageComparatorConstraints = true;
    }

    public function initFields_NoImageComparatorConstraints() {
        return $this;
    }
    public function jinit_NoImageComparatorConstraints_0() {
        $this->jinit_ImageComparatorConstraints_1(1);
        $this->initFields_NoImageComparatorConstraints();
        $this->setMaxNonMatchingPixelDeltas_1(\java\lang\Integer::$MAX_VALUE);
        return $this;
    }
    public function isColorAllowed_3($frame, $point, $color) {
        return true;
    }
    public function isImageValid_1($bufferedImage) {
        return true;
    }
}

\org\allbinary\input\automation\module\generic\constraints\NoImageComparatorConstraints::jclinit();

