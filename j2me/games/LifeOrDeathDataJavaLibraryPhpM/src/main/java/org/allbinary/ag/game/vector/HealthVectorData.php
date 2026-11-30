<?php
// Generated Code Do Not Modify
namespace org\allbinary\ag\game\vector;

class HealthVectorData extends \java\lang\Object_ {
    public static $jci_HealthVectorData = false;
    public static $points = null;

    public static function jclinit() {
        if (self::$jci_HealthVectorData) {
            return;
        }
        self::$jci_HealthVectorData = true;
        self::$points = \JR::arr([\JR::arr([\JR::arr([2, 1]), \JR::arr([3, 2]), \JR::arr([3, 2]), \JR::arr([4, 1]), \JR::arr([4, 1]), \JR::arr([5, 1]), \JR::arr([5, 1]), \JR::arr([6, 2]), \JR::arr([6, 2]), \JR::arr([6, 3]), \JR::arr([6, 3]), \JR::arr([3, 6]), \JR::arr([3, 6]), \JR::arr([0, 3]), \JR::arr([0, 3]), \JR::arr([0, 2]), \JR::arr([0, 2]), \JR::arr([1, 1]), \JR::arr([1, 1]), \JR::arr([2, 1]), \JR::arr([1000, 1000])])]);
    }

    public function initFields_HealthVectorData() {
        return $this;
    }

    public function jinit_HealthVectorData_0() {
        $this->jinit_Object_0();
        $this->initFields_HealthVectorData();
        return $this;
    }
}

\org\allbinary\ag\game\vector\HealthVectorData::jclinit();

