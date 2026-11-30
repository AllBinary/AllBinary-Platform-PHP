<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\installer;

class DynamicInitDb extends \org\allbinary\business\installer\InitDb {
    public static $jci_DynamicInitDb = false;

    public static function jclinit() {
        if (self::$jci_DynamicInitDb) {
            return;
        }
        self::$jci_DynamicInitDb = true;
    }

    public function initFields_DynamicInitDb() {
        return $this;
    }
    public function jinit_DynamicInitDb_1($abeClientInformation) {
        $this->jinit_InitDb_0();
        $this->initFields_DynamicInitDb();
        $this->setHelper_1(\org\allbinary\business\init\db\InitDbHelperFactory::getInstance_1($abeClientInformation));
        return $this;
    }
    public function jinit_DynamicInitDb_2($abeClientInformation, $databaseConnectionInfoInterface) {
        $this->jinit_InitDb_0();
        $this->initFields_DynamicInitDb();
        $this->setHelper_1(\org\allbinary\business\init\db\InitDbHelperFactory::getInstance_2($abeClientInformation, $databaseConnectionInfoInterface));
        return $this;
    }
}

\org\allbinary\business\installer\DynamicInitDb::jclinit();

