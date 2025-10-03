import java.io.*;
import java.net.*;
public class tcpserver 
{
    public final static int PORT = 13025;
    public static void main(String args[]) throws IOException 
    {
        ServerSocket s = new ServerSocket(PORT);
        System.out.println("Server started at port " + PORT);
        Socket ser = s.accept();
        System.out.println("Client connected: " + ser);
        BufferedReader in = new BufferedReader(new InputStreamReader(System.in));
        System.out.print("Enter a lowercase message to send to client: ");
        String inputStr = in.readLine();
        String upperStr = inputStr.toUpperCase();
        PrintWriter out = new PrintWriter(new OutputStreamWriter(ser.getOutputStream()), true);
        out.println(upperStr);
        ser.close();
        s.close();
    }
}