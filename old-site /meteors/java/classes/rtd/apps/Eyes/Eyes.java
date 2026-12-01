/*

    This class is a basic extension of the Applet class.  It would generally

    be used as the main class with a Java browser or the AppletViewer.  But

    an instance can be added to a subclass of Container.  To use this applet

    with a browser or the AppletViewer, create an html file with the

    following code:



    <HTML>

    <HEAD>

    <TITLE> Eyes </TITLE>

    </HEAD>

    <BODY>



    <APPLET CODE="Eyes.class" WIDTH=283 HEIGHT=190></APPLET>



    </BODY>



    </HTML>



    You can add controls to Eyes with Cafe Studio.

    (Menus can be added only to subclasses of Frame.)

 */



import java.awt.*;

import java.applet.*;



public class Eyes extends Applet {





    public void init() {



        super.init();



        setLayout(new BorderLayout());

        resize(300,200);



        add( "Center", new EyeCanvas( 40, 5, 100, 10 ) );

    }



    public boolean handleEvent(Event event) {

        return super.handleEvent(event);

    }



    //{{DECLARE_CONTROLS

    Label label1;

    //}}

}

