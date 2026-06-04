// This is a basic Flutter widget test.
//
// To perform an interaction with a widget in your test, use the WidgetTester
// utility in the flutter_test package. For example, you can send tap and scroll
// gestures. You can also use WidgetTester to find child widgets in the widget
// tree, read text, and verify that the values of widget properties are correct.

import 'package:flutter_test/flutter_test.dart';
import 'package:cipriani_size_manager/app.dart';

void main() {
  testWidgets('App loads home page', (WidgetTester tester) async {
    await tester.pumpWidget(const SizeManagerApp());
    expect(find.text('Cipriani Size Guide'), findsWidgets);
  });
}
