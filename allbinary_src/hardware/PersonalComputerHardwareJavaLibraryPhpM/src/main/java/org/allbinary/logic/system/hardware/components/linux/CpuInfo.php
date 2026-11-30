<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware\components\linux;

class CpuInfo extends \java\lang\Object_ {
    public $name = null;
    public static $jci_CpuInfo = false;
    public static $PROCESSOR = null;
    public static $VENDORID = null;
    public static $CPUFAMILY = null;
    public static $MODEL = null;
    public static $MODELNAME = null;
    public static $STEPPING = null;
    public static $CPUMHZ = null;
    public static $CACHESIZE = null;
    public static $FDIVBUG = null;
    public static $HLTBUG = null;
    public static $F00FBUG = null;
    public static $COMABUG = null;
    public static $FPU = null;
    public static $FPUEXCEPTION = null;
    public static $CPUIDLEVEL = null;
    public static $WP = null;
    public static $FLAGS = null;
    public static $BOGOMIPS = null;

    public static function jclinit() {
        if (self::$jci_CpuInfo) {
            return;
        }
        self::$jci_CpuInfo = true;
        self::$PROCESSOR = (new \org\allbinary\logic\system\hardware\components\linux\CpuInfo())->jinit_CpuInfo_1('processor');
        self::$VENDORID = (new \org\allbinary\logic\system\hardware\components\linux\CpuInfo())->jinit_CpuInfo_1('vendor_id');
        self::$CPUFAMILY = (new \org\allbinary\logic\system\hardware\components\linux\CpuInfo())->jinit_CpuInfo_1('cpu family');
        self::$MODEL = (new \org\allbinary\logic\system\hardware\components\linux\CpuInfo())->jinit_CpuInfo_1('model');
        self::$MODELNAME = (new \org\allbinary\logic\system\hardware\components\linux\CpuInfo())->jinit_CpuInfo_1('model name');
        self::$STEPPING = (new \org\allbinary\logic\system\hardware\components\linux\CpuInfo())->jinit_CpuInfo_1('stepping');
        self::$CPUMHZ = (new \org\allbinary\logic\system\hardware\components\linux\CpuInfo())->jinit_CpuInfo_1('cpu MHz');
        self::$CACHESIZE = (new \org\allbinary\logic\system\hardware\components\linux\CpuInfo())->jinit_CpuInfo_1('cache size');
        self::$FDIVBUG = (new \org\allbinary\logic\system\hardware\components\linux\CpuInfo())->jinit_CpuInfo_1('fdiv_bug');
        self::$HLTBUG = (new \org\allbinary\logic\system\hardware\components\linux\CpuInfo())->jinit_CpuInfo_1('hlt_bug');
        self::$F00FBUG = (new \org\allbinary\logic\system\hardware\components\linux\CpuInfo())->jinit_CpuInfo_1('f00f_bug');
        self::$COMABUG = (new \org\allbinary\logic\system\hardware\components\linux\CpuInfo())->jinit_CpuInfo_1('coma_bug');
        self::$FPU = (new \org\allbinary\logic\system\hardware\components\linux\CpuInfo())->jinit_CpuInfo_1('fpu');
        self::$FPUEXCEPTION = (new \org\allbinary\logic\system\hardware\components\linux\CpuInfo())->jinit_CpuInfo_1('fpu_exception');
        self::$CPUIDLEVEL = (new \org\allbinary\logic\system\hardware\components\linux\CpuInfo())->jinit_CpuInfo_1('cache size');
        self::$WP = (new \org\allbinary\logic\system\hardware\components\linux\CpuInfo())->jinit_CpuInfo_1('yes');
        self::$FLAGS = (new \org\allbinary\logic\system\hardware\components\linux\CpuInfo())->jinit_CpuInfo_1('flags');
        self::$BOGOMIPS = (new \org\allbinary\logic\system\hardware\components\linux\CpuInfo())->jinit_CpuInfo_1('bogomips');
    }

    public function initFields_CpuInfo() {
        return $this;
    }
    public function jinit_CpuInfo_1($name) {
        $this->jinit_Object_0();
        $this->initFields_CpuInfo();
        $this->name = $name;
        return $this;
    }
    public function toString_0() {
        return $this->name;
    }
}

\org\allbinary\logic\system\hardware\components\linux\CpuInfo::jclinit();

