package rtd.apps.GetLocalAddress;



import java.awt.*;

import java.applet.*;

import java.net.*;

import pub.awt.*;



public class GetLocalAddress extends Applet {



    private TextField name;

    private Label remote;



    public void init() {

        super.init();



        setLayout( new BorderLayout( 5, 5 ) );



        add( "Center", createLocalPanel() );

    }



    public boolean handleEvent(Event event) {

        return super.handleEvent(event);

    }





    public Panel createLocalPanel()

    {

        try {

            Panel p = new BorderPanel();

            p.setLayout( new GridLayout( 0, 1 ) );

            InetAddress local = InetAddress.getLocalHost();

            p.add( new Label( "Local IP Address", Label.CENTER ) );

            p.add( new Label( local.toString(), Label.CENTER ));

            return( p );

        } catch( UnknownHostException e ) { System.out.println(e); }

        return( null );

    }

}

