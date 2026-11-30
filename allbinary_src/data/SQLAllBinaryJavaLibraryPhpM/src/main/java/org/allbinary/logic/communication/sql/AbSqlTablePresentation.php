<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\sql;

class AbSqlTablePresentation extends \org\allbinary\logic\communication\sql\AbSqlBasic {
    public static $jci_AbSqlTablePresentation = false;

    public static function jclinit() {
        if (self::$jci_AbSqlTablePresentation) {
            return;
        }
        self::$jci_AbSqlTablePresentation = true;
    }

    public function initFields_AbSqlTablePresentation() {
        return $this;
    }
    public function jinit_AbSqlTablePresentation_1($databaseConnectionInfoInterface) {
        $this->jinit_AbSqlBasic_1($databaseConnectionInfoInterface);
        $this->initFields_AbSqlTablePresentation();
        return $this;
    }
}

\org\allbinary\logic\communication\sql\AbSqlTablePresentation::jclinit();

