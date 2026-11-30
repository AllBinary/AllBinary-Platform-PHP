<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\generator;

class UniqueIdGenerator extends \java\lang\Object_ implements \org\allbinary\data\generator\IdGeneratorInterface {
    public $logUtil = null;
    public $idGeneratorEntity = null;
    public $name = null;
    public static $jci_UniqueIdGenerator = false;
    public static $EXT = '.unq';

    public static function jclinit() {
        if (self::$jci_UniqueIdGenerator) {
            return;
        }
        self::$jci_UniqueIdGenerator = true;
    }

    public function initFields_UniqueIdGenerator() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_UniqueIdGenerator_0() {
        $this->jinit_Object_0();
        $this->initFields_UniqueIdGenerator();
        $this->idGeneratorEntity = \org\allbinary\data\tables\generator\IdGeneratorEntityFactory::getInstance_0();
        return $this;
    }
    public function initialize_1($value) {
        try {
            $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $vector->add_1($this->name);
            $vector->add_1(\JS::toString_0(\java\lang\Long::valueOf_1($value)));
            $this->idGeneratorEntity->insert_1($vector);
        } catch (\Throwable $jxN73232) {
            $jcN73232 = \JR::caught($jxN73232);
            if (($jcN73232 instanceof \java\lang\Exception)) {
                $e = $jcN73232;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->IDLOGGING)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'initialize', $e);
            }
            } else {
                throw $jxN73232;
            }
        }
    }
    public function setFile_2($filePathName, $name) {
        $this->name = $name;
    }
    public function getNext_0() {
        try {
            $idLong = $this->idGeneratorEntity->get_1($this->name);
            $newValue = \java\lang\Long::valueOf_1(\JR::ladd(\JN::longValue_0($idLong), 1));
            $this->idGeneratorEntity->update_2($this->name, $newValue);
            return \JN::toString_0($idLong);
        } catch (\Throwable $jxN73756) {
            $jcN73756 = \JR::caught($jxN73756);
            if (($jcN73756 instanceof \java\lang\Exception)) {
                $e = $jcN73756;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->IDLOGGING)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'getNext', $e);
            }
            return 'Error';
            } else {
                throw $jxN73756;
            }
        }
    }
}

\org\allbinary\data\generator\UniqueIdGenerator::jclinit();

