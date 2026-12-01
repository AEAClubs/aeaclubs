import java.awt.*;



public class EyeCanvas extends Canvas

{

    int x1, y1, x2, y2;         // Center Eye1 & Eye2

    int distanceBetween;        // Distance Between eyes

    int radius;                 // Inner radius of circle around eyes

    int thickness;              // Thickness of black circle around eyes

    int pr;                     // Radius of pupil

    int px1, py1, px2, py2;     // Center of pupil;



    int x, y;                   // Mouse location

    int oldpx1, oldpy1;         // Old Eye1 Location

    int oldpx2, oldpy2;         // Old Eye1 Location



    EyeCanvas( int radius, int thickness, int distanceBetween, int pupilRadius )

    {

        this.radius = radius;

        this.thickness = thickness;

        this.pr = pupilRadius;

        this.distanceBetween = distanceBetween;

    }



    public void update( Graphics g )

    {

        paint( g );

    }



    public void paint( Graphics g )

    {

        oldpx1 = px1;

        oldpy1 = py1;

        oldpx2 = px2;

        oldpy2 = py2;



        // Determine Center of Canvas

        Dimension dim = this.size();

        int centerX = dim.width/2;

        int centerY = dim.height/2;



        // Define center of circles for eyes

        px1 = x1 = centerX - distanceBetween/2;

        px2 = x2 = centerX + distanceBetween/2;

        py1 = y1 = centerY;

        py2 = y2 = centerY;



        double innerRadius = (double) (radius-pr);



        // Location of Eye 1

        double d1 = distance( x, y, x1, y1 );

        if ( d1 <= innerRadius )

        {

            px1 = x;

            py1 = y;

        }

        else

        {

            double bigy = y - y1;

            double bigx = x - x1;

            int littley = (int) (bigy*innerRadius/d1);

            int littlex = (int) (bigx*innerRadius/d1);

            px1 = x1 + littlex;

            py1 = y1 + littley;

        }



        // Location of Eye 2

        double d2 = distance( x, y, x2, y2 );

        if ( d2 <= innerRadius )

        {

            px2 = x;

            py2 = y;

        }

        else

        {

            double bigy = y - y2;

            double bigx = x - x2;

            int littley = (int) (bigy*innerRadius/d2);

            int littlex = (int) (bigx*innerRadius/d2);

            px2 = x2 + littlex;

            py2 = y2 + littley;

        }



        // Draw Eye1

        drawCircle( g, x1, y1, radius, thickness );

        clearCircle( g, oldpx1, oldpy1, pr );

        fillCircle( g, px1, py1, pr );



        // Draw Eye2

        drawCircle( g, x2, y2, radius, thickness );

        clearCircle( g, oldpx2, oldpy2, pr );

        fillCircle( g, px2, py2, pr );

    }



    public boolean mouseMove(Event evt, int x, int y)

    {

        this.x = x;

        this.y = y;



        repaint();

        return( true );

    }





    // Method to return distance between 2 points

    public double distance( int x1, int y1, int x2, int y2 )

    {

        int sqrd = ( x2 - x1 ) * ( x2 - x1 ) + ( y2 - y1 ) *( y2 - y1 );

        return Math.sqrt( (double)sqrd );

    }



    public void drawCircle( Graphics g, int x, int y, int r, int width )

    {

        for ( int i = 0; i < width; i++ )

        {

            drawCircle( g, x, y, r+i );

        }

    }



    public void drawCircle( Graphics g, int x, int y, int r )

    {

        g.drawArc( x-r, y-r, 2*r, 2*r, 0, 360 );

    }



    public void fillCircle( Graphics g, int x, int y, int r )

    {

        g.fillArc( x-r, y-r, 2*r, 2*r, 0, 360 );

    }



    public void clearCircle( Graphics g, int x, int y, int r )

    {

        Color fore = g.getColor();

        g.setColor( getBackground() );

        g.fillArc( x-r, y-r, 2*r, 2*r, 0, 360 );

        g.setColor( fore );

    }



}

