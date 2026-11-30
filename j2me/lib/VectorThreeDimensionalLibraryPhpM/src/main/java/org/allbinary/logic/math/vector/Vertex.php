<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\math\vector;

class Vertex extends \java\lang\Object_ {
    public $x = null;
    public $y = null;
    public $z = null;
    public static $jci_Vertex = false;

    public static function jclinit() {
        if (self::$jci_Vertex) {
            return;
        }
        self::$jci_Vertex = true;
    }

    public function initFields_Vertex() {
        $this->x = (new \org\allbinary\logic\math\BasicDecimal())->jinit_BasicDecimal_1(0);
        $this->y = (new \org\allbinary\logic\math\BasicDecimal())->jinit_BasicDecimal_1(0);
        $this->z = (new \org\allbinary\logic\math\BasicDecimal())->jinit_BasicDecimal_1(0);
        return $this;
    }
    public function jinit_Vertex_0() {
        $this->jinit_Object_0();
        $this->initFields_Vertex();
        return $this;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $positionStrings = \org\allbinary\math\PositionStrings::getInstance_0();
        $stringBuffer->append_1($positionStrings->X_LABEL);
        $stringBuffer->append_1($this->x->toString_0());
        $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
        $stringBuffer->append_1($positionStrings->Y_LABEL);
        $stringBuffer->append_1($this->y->toString_0());
        $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
        $stringBuffer->append_1($positionStrings->Z_LABEL);
        $stringBuffer->append_1($this->z->toString_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\logic\math\vector\Vertex::jclinit();

