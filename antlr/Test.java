package antlr;

import org.antlr.runtime.*;
import java.nio.file.*;

public class Test {

   public static void main(String[] args) throws Exception {

      String input = new String(
          java.nio.file.Files.readAllBytes(
              java.nio.file.Paths.get("input.txt")
          )
      );

      ANTLRStringStream cs = new ANTLRStringStream(input);
      TLexer lexer = new TLexer(cs);
      CommonTokenStream tokens = new CommonTokenStream(lexer);

      TParser parser = new TParser(tokens);
      parser.inicio();
   }
}