import java.io.*;
import java.net.*;
public class tcpclient
{
    public static void main(String args[]) throws IOException 
    {
        Socket ser = new Socket(InetAddress.getByName(null), 13025);
        BufferedReader in = new BufferedReader(new InputStreamReader(ser.getInputStream()));
        String receivedStr = in.readLine();
        System.out.println("Received message from server (in uppercase): " + receivedStr);
        ser.close();
    }
}6