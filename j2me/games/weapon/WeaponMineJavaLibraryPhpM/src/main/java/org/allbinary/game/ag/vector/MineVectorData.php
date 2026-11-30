<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\vector;

class MineVectorData extends \java\lang\Object_ {
    public static $jci_MineVectorData = false;
    public static $points = null;

    public static function jclinit() {
        if (self::$jci_MineVectorData) {
            return;
        }
        self::$jci_MineVectorData = true;
        self::$points = \JR::arr([\JR::arr([\JR::arr([10, 5]), \JR::arr([2, 6]), \JR::arr([1000, 1000]), \JR::arr([2, 2]), \JR::arr([10, 9]), \JR::arr([1000, 1000]), \JR::arr([10, 2]), \JR::arr([2, 9]), \JR::arr([1000, 1000]), \JR::arr([2, 5]), \JR::arr([10, 6]), \JR::arr([1000, 1000]), \JR::arr([7, 9]), \JR::arr([5, 2]), \JR::arr([1000, 1000]), \JR::arr([7, 2]), \JR::arr([5, 9]), \JR::arr([1000, 1000])])]);
    }

    public function initFields_MineVectorData() {
        return $this;
    }
    public function jinit_MineVectorData_0() {
        $this->jinit_Object_0();
        $this->initFields_MineVectorData();
        return $this;
    }
}

\org\allbinary\game\ag\vector\MineVectorData::jclinit();

